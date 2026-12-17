<?php

namespace App\Controllers\Admin;

use App\Libraries\Catalog;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;

class ProductsController extends AdminController
{
    public function index()
    {
        $q   = trim((string) $this->request->getGet('q'));
        $cat = (int) $this->request->getGet('category');
        $st  = (string) $this->request->getGet('status');
        $b = $this->catalog->query(false);
        if ($q !== '') {
            $b->groupStart()->like('p.name', $q)->orLike('p.sku', $q)->groupEnd();
        }
        if ($cat) {
            $b->where('p.category_id', $cat);
        }
        if ($st === 'active') {
            $b->where('p.is_active', 1);
        } elseif ($st === 'draft') {
            $b->where('p.is_active', 0);
        }
        $products = $this->catalog->hydrate($b->orderBy('p.name')->get()->getResultArray());
        if ($st === 'oos') {
            $products = array_values(array_filter($products, static fn ($p) => ! $p['in_stock']));
        }
        return $this->render('products/index', [
            'title' => 'Products', 'products' => $products, 'q' => $q, 'cat' => $cat, 'st' => $st,
            'categories' => db_connect()->table('categories')->orderBy('name')->get()->getResultArray(),
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        $p = $this->catalog->find($id, false);
        if (! $p) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->form($p);
    }

    private function form(?array $p)
    {
        return $this->render('products/form', [
            'title' => $p ? 'Edit: ' . $p['name'] : 'New product',
            'p' => $p,
            'categories' => db_connect()->table('categories')->orderBy('sort_order')->orderBy('name')->get()->getResultArray(),
            'sales' => $p ? db_connect()->table('order_items')->selectSum('qty')->selectSum('line_total')->where('product_id', $p['id'])->get()->getRowArray() : null,
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function update(int $id)
    {
        if (! model(ProductModel::class)->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->save($id);
    }

    private function save(?int $id)
    {
        $rules = [
            'name' => 'required|max_length[200]',
            'slug' => 'permit_empty|alpha_dash|max_length[220]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'sku' => 'permit_empty|max_length[60]',
            'short_description' => 'permit_empty|max_length[400]',
            'base_price' => 'permit_empty|decimal',
            'sale_price' => 'permit_empty|decimal',
            'stock_qty' => 'permit_empty|integer',
            'low_stock_threshold' => 'permit_empty|integer',
            'dilution_min' => 'permit_empty|integer|greater_than[0]',
            'dilution_max' => 'permit_empty|integer|greater_than[0]',
            'image_url' => 'permit_empty|valid_url_strict|max_length[255]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $in = $this->request->getPost();
        $db = db_connect();
        $slug = url_title($in['slug'] ?: $in['name'], '-', true);
        $dupe = $db->table('products')->where('slug', $slug);
        if ($id) {
            $dupe->where('id !=', $id);
        }
        if ($dupe->countAllResults()) {
            return redirect()->back()->withInput()->with('error', 'Another product already uses the URL slug “' . $slug . '”.');
        }
        $nul = static fn ($v) => ($v === '' || $v === null) ? null : $v;
        $data = [
            'name' => trim($in['name']), 'slug' => $slug, 'category_id' => (int) $in['category_id'], 'sku' => $nul($in['sku'] ?? ''),
            'short_description' => $nul($in['short_description'] ?? ''), 'long_description' => $nul($in['long_description'] ?? ''),
            'usage_instructions' => $nul($in['usage_instructions'] ?? ''), 'safety_info' => $nul($in['safety_info'] ?? ''),
            'badge' => $nul($in['badge'] ?? ''), 'is_concentrate' => empty($in['is_concentrate']) ? 0 : 1,
            'dilution_min' => $nul($in['dilution_min'] ?? ''), 'dilution_max' => $nul($in['dilution_max'] ?? ''),
            'base_price' => $nul($in['base_price'] ?? ''), 'sale_price' => $nul($in['sale_price'] ?? ''),
            'stock_qty' => $nul($in['stock_qty'] ?? ''), 'low_stock_threshold' => (int) ($in['low_stock_threshold'] ?? 5),
            'is_active' => empty($in['is_active']) ? 0 : 1, 'is_featured' => empty($in['is_featured']) ? 0 : 1,
            'allow_reviews' => empty($in['allow_reviews']) ? 0 : 1,
            'meta_title' => $nul($in['meta_title'] ?? ''), 'meta_description' => $nul($in['meta_description'] ?? ''),
            'tier_mode' => in_array($in['tier_mode'] ?? 'global', ['global', 'custom', 'none'], true) ? $in['tier_mode'] : 'global',
            'min_order_qty' => max(1, (int) ($in['min_order_qty'] ?? 1)),
            'max_order_qty' => ($in['max_order_qty'] ?? '') === '' ? null : max(1, (int) $in['max_order_qty']),
            'qty_step' => max(1, (int) ($in['qty_step'] ?? 1)),
            'bundle_eligible' => empty($in['bundle_eligible']) ? 0 : 1,
        ];
        if ($data['max_order_qty'] !== null && $data['max_order_qty'] < $data['min_order_qty']) {
            return redirect()->back()->withInput()->with('error', 'Maximum order quantity cannot be below the minimum.');
        }
        $tiers = self::parseTiers((array) ($in['tiers'] ?? []));
        if ($data['tier_mode'] === 'custom' && ! $tiers) {
            return redirect()->back()->withInput()->with('error', 'Add at least one bulk tier, or switch bulk pricing to “store default” / “none”.');
        }
        if ($data['dilution_min'] && $data['dilution_max'] && $data['dilution_min'] > $data['dilution_max']) {
            [$data['dilution_min'], $data['dilution_max']] = [$data['dilution_max'], $data['dilution_min']];
        }

        try {
            $existing = $id ? model(ProductModel::class)->find($id) : null;
            // main image: upload > URL > keep
            if ($path = $this->storeUpload($this->request->getFile('image'), 'products', ['jpg', 'jpeg', 'png', 'webp'])) {
                $data['image_path'] = $path;
            } elseif (! empty($in['image_url'])) {
                $data['image_path'] = $in['image_url'];
            } elseif (! empty($in['remove_image'])) {
                $data['image_path'] = null;
            }
            // gallery
            $gallery = json_decode($existing['gallery'] ?? '', true) ?: [];
            $gallery = array_values(array_diff($gallery, (array) ($in['remove_gallery'] ?? [])));
            foreach ($this->request->getFileMultiple('gallery') ?? [] as $f) {
                if ($gp = $this->storeUpload($f, 'products', ['jpg', 'jpeg', 'png', 'webp'])) {
                    $gallery[] = $gp;
                }
            }
            $data['gallery'] = $gallery ? json_encode($gallery) : null;
            // SDS
            if ($sds = $this->storeUpload($this->request->getFile('sds'), 'sds', ['pdf'], 10240)) {
                $data['sds_file_path'] = $sds;
            } elseif (! empty($in['remove_sds'])) {
                $data['sds_file_path'] = null;
            }
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $db->transStart();
        $m = model(ProductModel::class);
        if ($id) {
            $m->update($id, $data);
        } else {
            $id = (int) $m->insert($data, true);
        }
        $this->saveVariants($id, (array) ($in['variants'] ?? []));
        self::saveTiers($id, $tiers);
        $db->transComplete();

        log_activity($existing ? 'product.update' : 'product.create', 'product', $id, $data['name']);
        return redirect()->to('admin/products/' . $id . '/edit')->with('success', 'Product saved.');
    }

    /**
     * variants[type][n][id|label|price|sale_price|sku|stock_qty|litres]
     * Existing option ids are preserved (keeps carts/lists valid); rows removed in the form are deleted.
     */
    private function saveVariants(int $productId, array $variants): void
    {
        $db = db_connect();
        $keepTypes = [];
        foreach (['size', 'pack', 'fragrance'] as $tIdx => $type) {
            $rows = array_values(array_filter((array) ($variants[$type] ?? []), static fn ($r) => trim((string) ($r['label'] ?? '')) !== ''));
            if (! $rows) {
                continue;
            }
            $vt = $db->table('product_variant_types')->where('product_id', $productId)->where('type', $type)->get()->getRowArray();
            if ($vt) {
                $vtId = (int) $vt['id'];
            } else {
                $db->table('product_variant_types')->insert(['product_id' => $productId, 'type' => $type, 'sort_order' => $tIdx]);
                $vtId = (int) $db->insertID();
            }
            $keepTypes[] = $vtId;
            $keepOpts = [];
            foreach ($rows as $i => $r) {
                $num = static fn ($v) => ($v === '' || $v === null) ? null : $v;
                $row = [
                    'variant_type_id' => $vtId, 'label' => trim($r['label']),
                    'price' => $num($r['price'] ?? ''),
                    'sale_price' => $num($r['sale_price'] ?? ''), 'sku' => $num(trim($r['sku'] ?? '')),
                    'stock_qty' => $num($r['stock_qty'] ?? ''), 'litres' => $num($r['litres'] ?? '') ?? Catalog::litresFromLabel(trim($r['label'])),
                    'sort_order' => $i,
                ];
                $optId = (int) ($r['id'] ?? 0);
                $owned = $optId && $db->table('product_variant_options')->where('id', $optId)->where('variant_type_id', $vtId)->countAllResults();
                if ($owned) {
                    $db->table('product_variant_options')->where('id', $optId)->update($row);
                } else {
                    $db->table('product_variant_options')->insert($row);
                    $optId = (int) $db->insertID();
                }
                $keepOpts[] = $optId;
            }
            $db->table('product_variant_options')->where('variant_type_id', $vtId)->whereNotIn('id', $keepOpts)->delete();
        }
        $del = $db->table('product_variant_types')->where('product_id', $productId);
        if ($keepTypes) {
            $del->whereNotIn('id', $keepTypes);
        }
        $del->delete();
    }

    /**
     * Clean tier rows: tiers[n][min_qty|percent] → sorted, de-duplicated, 2..9999 units, 0.01..90 %.
     * Percentages must increase with quantity so buying more never costs more per unit.
     */
    public static function parseTiers(array $rows): array
    {
        $out = [];
        foreach ($rows as $r) {
            $q = (int) ($r['min_qty'] ?? 0);
            $pc = round((float) str_replace(',', '.', (string) ($r['percent'] ?? 0)), 2);
            if ($q >= 2 && $q <= 9999 && $pc > 0 && $pc <= 90) {
                $out[$q] = $pc;
            }
        }
        ksort($out);
        $clean = [];
        $last = 0.0;
        foreach ($out as $q => $pc) {
            if ($pc > $last) {
                $clean[] = ['min_qty' => $q, 'percent' => $pc];
                $last = $pc;
            }
        }
        return $clean;
    }

    public static function saveTiers(int $productId, array $tiers): void
    {
        $db = db_connect();
        $db->table('product_price_tiers')->where('product_id', $productId)->delete();
        foreach ($tiers as $t) {
            $db->table('product_price_tiers')->insert(['product_id' => $productId] + $t);
        }
    }

    public function delete(int $id)
    {
        $p = model(ProductModel::class)->find($id);
        if (! $p) {
            throw PageNotFoundException::forPageNotFound();
        }
        $hasOrders = db_connect()->table('order_items')->where('product_id', $id)->countAllResults() > 0;
        if ($hasOrders) {
            model(ProductModel::class)->update($id, ['is_active' => 0]);
            log_activity('product.archive', 'product', $id, $p['name']);
            return redirect()->to('admin/products')->with('success', '“' . $p['name'] . '” has order history, so it was archived (hidden from the store) instead of deleted.');
        }
        model(ProductModel::class)->delete($id);
        log_activity('product.delete', 'product', $id, $p['name']);
        return redirect()->to('admin/products')->with('success', 'Product deleted.');
    }

    public function duplicate(int $id)
    {
        $p = $this->catalog->find($id, false);
        if (! $p) {
            throw PageNotFoundException::forPageNotFound();
        }
        $db = db_connect();
        $db->transStart();
        $base = $p['slug'] . '-copy';
        $slug = $base;
        $n = 2;
        while ($db->table('products')->where('slug', $slug)->countAllResults()) {
            $slug = $base . '-' . $n++;
        }
        $row = $db->table('products')->where('id', $id)->get()->getRowArray();
        unset($row['id'], $row['created_at'], $row['updated_at']);
        $row = array_merge($row, ['name' => $p['name'] . ' (copy)', 'slug' => $slug, 'is_active' => 0, 'views' => 0, 'external_id' => null, 'sku' => null]);
        $newId = (int) model(ProductModel::class)->insert($row, true);
        foreach ($p['variants'] as $v) {
            $db->table('product_variant_types')->insert(['product_id' => $newId, 'type' => $v['type'], 'sort_order' => 0]);
            $vt = (int) $db->insertID();
            foreach ($v['options'] as $o) {
                unset($o['id']);
                $o['variant_type_id'] = $vt;
                $o['sku'] = null;
                $db->table('product_variant_options')->insert($o);
            }
        }
        $db->transComplete();
        log_activity('product.duplicate', 'product', $newId, 'from #' . $id);
        return redirect()->to('admin/products/' . $newId . '/edit')->with('success', 'Duplicated as a draft. Review and publish when ready.');
    }

    public function bulk()
    {
        $ids = array_filter(array_map('intval', (array) $this->request->getPost('ids')));
        $action = (string) $this->request->getPost('action');
        if (! $ids) {
            return redirect()->back()->with('error', 'Select at least one product.');
        }
        $b = db_connect()->table('products')->whereIn('id', $ids);
        match ($action) {
            'activate'   => $b->update(['is_active' => 1]),
            'deactivate' => $b->update(['is_active' => 0]),
            'feature'    => $b->update(['is_featured' => 1]),
            'unfeature'  => $b->update(['is_featured' => 0]),
            default      => null,
        };
        log_activity('product.bulk.' . $action, 'product', null, implode(',', $ids));
        return redirect()->back()->with('success', count($ids) . ' product(s) updated.');
    }
}
