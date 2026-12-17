<?php

namespace App\Libraries;

/**
 * Imports a WooCommerce product export CSV (simple + variable products).
 * Products are matched on WooCommerce ID, then slug; variant options on label,
 * so re-importing updates prices without breaking existing carts/orders.
 */
class WooImporter
{
    private $db;
    private array $report = ['created' => 0, 'updated' => 0, 'variants' => 0, 'skipped' => [], 'errors' => []];

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function import(string $file, ?int $defaultCategoryId = null, bool $updateExisting = true): array
    {
        $fh = fopen($file, 'r');
        if (! $fh) {
            $this->report['errors'][] = 'Could not open the uploaded file.';
            return $this->report;
        }
        $header = fgetcsv($fh, 0, ',', '"', '\\');
        if (! $header) {
            $this->report['errors'][] = 'The CSV file is empty.';
            return $this->report;
        }
        $header = array_map(static fn ($h) => trim(preg_replace('/^\xEF\xBB\xBF/', '', $h)), $header);
        foreach (['ID', 'Type', 'Name'] as $req) {
            if (! in_array($req, $header, true)) {
                $this->report['errors'][] = 'Missing required column "' . $req . '" — is this a WooCommerce product export?';
                return $this->report;
            }
        }

        $parents = [];
        $variations = [];
        while (($row = fgetcsv($fh, 0, ',', '"', '\\')) !== false) {
            if (count($row) < count($header)) {
                $row = array_pad($row, count($header), '');
            }
            $r = array_combine($header, array_slice($row, 0, count($header)));
            $type = strtolower(trim($r['Type']));
            if ($type === 'variation') {
                $variations[] = $r;
            } elseif (in_array($type, ['simple', 'variable'], true)) {
                $parents[$r['ID']] = $r;
            } else {
                $this->report['skipped'][] = $r['Name'] . ' (type "' . $type . '" not supported)';
            }
        }
        fclose($fh);

        $this->db->transStart();
        $map = [];
        foreach ($parents as $wcId => $r) {
            $map[$wcId] = $this->upsertProduct($r, $defaultCategoryId, $updateExisting);
        }
        foreach ($variations as $v) {
            $parentWc = preg_replace('/^id:/', '', trim($v['Parent'] ?? ''));
            $pid      = $map[$parentWc] ?? null;
            if (! $pid) {
                $this->report['skipped'][] = $v['Name'] . ' (parent not found)';
                continue;
            }
            $this->upsertVariation($pid, $v, $parents[$parentWc] ?? []);
        }
        $this->db->transComplete();
        if ($this->db->transStatus() === false) {
            $this->report['errors'][] = 'Database error — nothing was imported.';
        }
        return $this->report;
    }

    private static function price(?string $v): ?float
    {
        $v = trim((string) $v);
        if ($v === '') {
            return null;
        }
        // Woo exports may use comma decimals ("40,25") or thousands separators ("1,234.50")
        if (preg_match('/^\d{1,3}(\.\d{3})*,\d+$/', $v) || preg_match('/^\d+,\d{1,2}$/', $v)) {
            $v = str_replace(['.', ','], ['', '.'], $v);
        } else {
            $v = str_replace(',', '', $v);
        }
        return is_numeric($v) ? round((float) $v, 2) : null;
    }

    private static function cleanHtml(?string $html): string
    {
        $t = preg_replace('/\[\/?et_pb_[^\]]*\]/', ' ', (string) $html); // Divi builder shortcodes
        $t = preg_replace('/\[[^\]]+\]/', ' ', $t);
        $t = html_entity_decode(strip_tags($t, '<p><br><ul><ol><li><strong><em><b><i>'), ENT_QUOTES);
        return trim(preg_replace('/\s+/', ' ', $t));
    }

    private static function niceName(string $n): string
    {
        $n = trim($n);
        return mb_strtoupper($n) === $n || mb_strtolower($n) === $n ? ucwords(mb_strtolower($n)) : ucwords($n);
    }

    private function categoryId(string $cats, ?int $default): int
    {
        $first = trim(explode(',', explode('>', $cats)[0])[0] ?? '');
        if ($first === '' || strcasecmp($first, 'Uncategorised') === 0 || strcasecmp($first, 'Uncategorized') === 0) {
            if ($default) {
                return $default;
            }
            $first = 'Uncategorised';
        }
        $slug = url_title($first, '-', true);
        $row  = $this->db->table('categories')->where('slug', $slug)->get()->getRowArray();
        if ($row) {
            return (int) $row['id'];
        }
        $this->db->table('categories')->insert(['name' => $first, 'slug' => $slug, 'is_active' => 1, 'created_at' => now_dt(), 'updated_at' => now_dt()]);
        return (int) $this->db->insertID();
    }

    private function upsertProduct(array $r, ?int $defaultCat, bool $update): int
    {
        $name = self::niceName($r['Name']);
        $slug = url_title($name, '-', true);
        $existing = $this->db->table('products')->where('external_id', $r['ID'])->get()->getRowArray()
            ?: $this->db->table('products')->where('slug', $slug)->get()->getRowArray();

        $images = array_filter(array_map('trim', explode(',', (string) ($r['Images'] ?? ''))));
        $data = [
            'name'              => $name,
            'sku'               => trim($r['SKU'] ?? '') ?: null,
            'external_id'       => $r['ID'],
            'is_active'         => (int) ($r['Published'] ?? 1) === 1 ? 1 : 0,
            'is_featured'       => (int) ($r['Is featured?'] ?? 0),
            'updated_at'        => now_dt(),
        ];
        if ($short = self::cleanHtml($r['Short description'] ?? '')) {
            $data['short_description'] = mb_substr(strip_tags($short), 0, 400);
        }
        if ($long = self::cleanHtml($r['Description'] ?? '')) {
            $data['long_description'] = $long;
        }
        if ($images) {
            $data['image_path'] = array_shift($images);
            $data['gallery']    = $images ? json_encode(array_values($images)) : null;
        }
        if (strtolower($r['Type']) === 'simple') {
            $data['base_price'] = self::price($r['Regular price'] ?? '');
            $data['sale_price'] = self::price($r['Sale price'] ?? '');
            $stock = trim($r['Stock'] ?? '');
            $data['stock_qty'] = $stock === '' ? null : (int) $stock;
        }

        if ($existing) {
            if ($update) {
                // Keep curated copy/category if the CSV has none
                $this->db->table('products')->where('id', $existing['id'])->update($data);
                $this->report['updated']++;
            }
            return (int) $existing['id'];
        }
        $data += [
            'slug'        => $this->uniqueSlug($slug),
            'category_id' => $this->categoryId((string) ($r['Categories'] ?? ''), $defaultCat),
            'created_at'  => now_dt(),
        ];
        $this->db->table('products')->insert($data);
        $this->report['created']++;
        return (int) $this->db->insertID();
    }

    private function uniqueSlug(string $slug): string
    {
        $base = $slug;
        $i = 2;
        while ($this->db->table('products')->where('slug', $slug)->countAllResults() > 0) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function upsertVariation(int $productId, array $v, array $parent): void
    {
        $attrName = strtolower(trim($v['Attribute 1 name'] ?? ($parent['Attribute 1 name'] ?? 'size')));
        $type = match (true) {
            str_contains($attrName, 'pack')                                  => 'pack',
            str_contains($attrName, 'fragrance'), str_contains($attrName, 'scent') => 'fragrance',
            default                                                          => 'size',
        };
        $label = trim($v['Attribute 1 value(s)'] ?? '');
        $price = self::price($v['Regular price'] ?? '');
        if ($label === '') {
            $this->report['skipped'][] = $v['Name'] . ' (no attribute value)';
            return;
        }
        if ($price === null && $type !== 'fragrance') {
            $this->report['skipped'][] = $v['Name'] . ' (no price — not sold online)';
            return;
        }
        $vt = $this->db->table('product_variant_types')->where('product_id', $productId)->where('type', $type)->get()->getRowArray();
        if (! $vt) {
            $this->db->table('product_variant_types')->insert(['product_id' => $productId, 'type' => $type, 'sort_order' => 0]);
            $vtId = (int) $this->db->insertID();
        } else {
            $vtId = (int) $vt['id'];
        }
        $stock = trim($v['Stock'] ?? '');
        $row = [
            'label'      => $label,
            'price'      => $price,
            'sale_price' => self::price($v['Sale price'] ?? ''),
            'sku'        => trim($v['SKU'] ?? '') ?: null,
            'litres'     => Catalog::litresFromLabel($label),
            // Sort by volume where possible so 400ml sorts before 1L regardless of export order
            'sort_order' => ($l = Catalog::litresFromLabel($label)) ? (int) round($l * 1000) : (int) ($v['Position'] ?? 0),
        ];
        if ($stock !== '') {
            $row['stock_qty'] = (int) $stock;
        }
        $opt = $this->db->table('product_variant_options')->where('variant_type_id', $vtId)->where('label', $label)->get()->getRowArray();
        if ($opt) {
            $this->db->table('product_variant_options')->where('id', $opt['id'])->update($row);
        } else {
            $this->db->table('product_variant_options')->insert($row + ['variant_type_id' => $vtId]);
        }
        $this->report['variants']++;
    }
}
