<?php

namespace App\Database\Seeds;

use App\Libraries\Catalog;
use CodeIgniter\Database\Seeder;

/**
 * Production seed: settings, categories, the 8-product catalogue (prices from the
 * live WooCommerce export), shipping zones, starter coupons and the first admin.
 *   php spark db:seed StoreSeeder
 */
class StoreSeeder extends Seeder
{
    /** Random first-admin password, readable by the web installer. Never stored in plain text. */
    public static ?string $adminPassword = null;

    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // ---------------- settings ----------------
        $settings = [
            'store_name'              => 'Versatile Products',
            'store_tagline'           => 'Commercial cleaning chemicals and dosing systems for South African businesses.',
            'store_email'             => 'sales@versatileproducts.co.za',
            'admin_notify_email'      => 'sales@versatileproducts.co.za',
            'store_phone'             => '+27 (0)00 000 0000',
            'store_whatsapp'          => '',
            'store_address'           => 'Add warehouse / showroom address, Gauteng',
            'store_hours'             => 'Mon–Fri, 08:00–17:00',
            'company_reg'             => '',
            'company_vat_number'      => '',
            'currency_symbol'         => 'R',
            'vat_rate'                => '15',
            'prices_include_vat'      => '1',
            'free_shipping_threshold' => '2500',
            'min_order_amount'        => '0',
            'allow_backorders'        => '0',
            'order_prefix'            => 'VP',
            'promo_bar'               => 'Free delivery on orders over R2,500 (Gauteng metro) · Safety Data Sheets available on every product',
            'volume_pricing_enabled'  => '1',
            'volume_tiers'            => json_encode([
                ['min_qty' => 6, 'percent' => 5],
                ['min_qty' => 12, 'percent' => 8],
                ['min_qty' => 24, 'percent' => 12],
            ]),
            'payment_payfast_enabled' => '1',
            'payment_eft_enabled'     => '1',
            'payment_account_enabled' => '1',
            'payment_cod_enabled'     => '1',
            'payfast_sandbox'         => '1',
            'payfast_merchant_id'     => '',
            'payfast_merchant_key'    => '',
            'payfast_passphrase'      => '',
            'bank_details'            => "Bank: [Bank name]\nAccount name: Versatile Products\nAccount no: [0000000000]\nBranch code: [000000]\nReference: your order number",
            'collect_address'         => 'Add warehouse collection address',
            'stat_years'              => '15+',
            'stat_accounts'           => '500+',
            'stat_provinces'          => '9',
            'social_facebook'         => '',
            'social_instagram'        => '',
            'social_linkedin'         => '',
            'quote_validity_days'     => '14',
        ];
        foreach ($settings as $k => $v) {
            if (! $this->db->table('settings')->where('name', $k)->countAllResults()) {
                $this->db->table('settings')->insert(['name' => $k, 'value' => $v]);
            }
        }

        // ---------------- categories ----------------
        $cats = [
            ['Surface & multi-purpose cleaners', 'spray', 'Everyday cleaners for floors, counters, fittings and most sealed surfaces.'],
            ['Disinfectants & sanitisers', 'shield', 'Bleach and disinfecting products for hygiene-critical areas.'],
            ['Degreasers & industrial solvents', 'wrench', 'Heavy-duty degreasers for kitchens, workshops and plant floors.'],
            ['Dishwashing & kitchen chemicals', 'utensils', 'Dish washing liquids and kitchen chemicals for commercial and home use.'],
            ['Personal & hygiene care', 'hand', 'Bulk shampoo and personal hygiene products for refill dispensers.'],
        ];
        $catIds = [];
        foreach ($cats as $i => [$name, $icon, $desc]) {
            $slug = url_title($name, '-', true);
            $row  = $this->db->table('categories')->where('slug', $slug)->get()->getRowArray();
            if (! $row) {
                $this->db->table('categories')->insert(['name' => $name, 'slug' => $slug, 'icon' => $icon, 'description' => $desc, 'sort_order' => $i, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
                $catIds[$name] = (int) $this->db->insertID();
            } else {
                $catIds[$name] = (int) $row['id'];
            }
        }

        // ---------------- products ----------------
        $std  = [['1L', 40.25], ['2L', 72.45], ['5L', 152.95], ['20L', 563.50], ['25L', 724.50]];
        $wide = [['400ml', 24.47], ['750ml', 31.80], ['1L', 37.03], ['2L', 64.40], ['5L', 104.65], ['20L', 287.50], ['25L', 402.50]];
        $concentrateUse = "Dilute with clean water before use. Start at the weaker ratio for routine cleaning and increase strength for heavy soiling. Apply with a mop, cloth or trigger spray, allow a short contact time, then wipe or rinse.";
        $generalSafety  = "Keep out of reach of children. Avoid contact with eyes; if contact occurs rinse thoroughly with water. Do not mix with other chemicals. Store closed, upright and out of direct sunlight. Refer to the Safety Data Sheet for full handling information.";

        $products = [
            ['Pine Gel', 'pine-gel', 'Surface & multi-purpose cleaners', null, true, [10, 50], 'a.jpg', $std,
                'Thick pine gel cleaner with disinfecting action for floors, drains and bathrooms.',
                'Pine Gel is a thick, clingy gel formula built for floors, drains, toilets and bathroom surfaces where a standard liquid runs off too fast. Dilutes down for routine mopping or applies near-neat for stronger disinfecting jobs, leaving the classic pine scent behind. Sold in sizes from 1L bottles up to 25L drums for high-volume sites.', '987495844'],
            ['Hair Shampoo', 'hair-shampoo', 'Personal & hygiene care', null, false, null, 'b.jpg',
                [['1L', 32.20], ['2L', 48.30], ['5L', 104.65], ['20L', 405.80], ['25L', 515.20]],
                'Everyday hair shampoo supplied in bulk sizes for salons, gyms and hospitality.',
                "A general-purpose hair shampoo supplied in bulk refill sizes, suited to gyms, hospitality back-of-house, salons and any site refilling shower dispensers regularly. Available from 1L bottles through to 25L drums to match the site's refill volume.", '987495851'],
            ['General Purpose Cleaner', 'general-purpose-cleaner', 'Surface & multi-purpose cleaners', 'Bestseller', true, [20, 80], 'c.jpg',
                [['1L', 48.30], ['2L', 88.55], ['5L', 104.65], ['20L', 418.60], ['25L', 507.15]],
                'All-round surface cleaner concentrate for daily cleaning across most sealed surfaces.',
                'A general purpose cleaner concentrate for everyday use on floors, counters and fittings across offices, retail and hospitality sites. Dilutes to stretch a single container across routine cleaning, keeping cost-per-litre down on larger sites. Supplied from 1L up to 25L drums.', '987495858'],
            ['Degreaser Regular', 'degreaser-regular', 'Degreasers & industrial solvents', null, true, [10, 40], 'd.jpg',
                [['1L', 40.25], ['2L', 64.40], ['5L', 144.90], ['20L', 547.40], ['25L', 644.00]],
                'Everyday degreaser concentrate for kitchens, workshops and plant floors.',
                'An everyday degreaser concentrate for cutting through grease build-up in kitchens, workshops and around machinery. Dilutes for routine use or applies stronger for tougher jobs, then rinses clean without leaving an oily residue behind. Sized from 1L bottles to 25L drums.', '987495865'],
            ['Dish Washing Liquid Regular', 'dish-washing-liquid-regular', 'Dishwashing & kitchen chemicals', 'Bestseller', false, null, 'e.jpg', $wide,
                'Everyday dish washing liquid for commercial and household kitchens.',
                'A reliable everyday dish washing liquid for commercial kitchens and households alike, cutting through food grease on crockery, pots and utensils. Available in the widest size range in the catalogue, from a 400ml bottle for home use up to a 25L drum for commercial kitchens.', '987495872'],
            ['Versatile All Purpose Cleaner', 'versatile-all-purpose-cleaner', 'Surface & multi-purpose cleaners', 'Bestseller', true, [20, 100], '1.jpg', $wide,
                'Our flagship all purpose cleaner, for everyday cleaning across the whole site.',
                'Versatile All Purpose Cleaner is our flagship everyday cleaner, built to handle most sealed surfaces around a site without needing a separate product for every room. Supplied across the widest size range, from a 400ml bottle for small teams up to a 25L drum for larger facilities.', '987495885'],
            ['Versatile Multi Purpose Cleaner', 'versatile-multi-purpose-cleaner', 'Surface & multi-purpose cleaners', null, true, [20, 80], '2.jpg', $wide,
                'Multi-surface cleaner for routine cleaning across floors, counters and fittings.',
                'Versatile Multi Purpose Cleaner handles routine cleaning across floors, counters and fittings where a single product needs to do several jobs. Same size range as our All Purpose Cleaner, from 400ml through to 25L, so sites can standardise ordering across both lines.', '987495893'],
            ['Versatile Bleach', 'versatile-bleach', 'Disinfectants & sanitisers', 'New', false, null, null,
                [['1L', 32.20], ['2L', 48.30], ['5L', 67.62], ['20L', 297.85], ['25L', 338.10]],
                'Household-strength bleach for disinfecting and stain removal.',
                'Versatile Bleach is a household-strength bleach for disinfecting hard surfaces and tackling stains on whites, sold from 1L bottles up to 25L drums. As with any bleach, use in a ventilated area and never mix with other cleaning chemicals.', '987495901'],
        ];

        foreach ($products as $i => [$name, $slug, $cat, $badge, $conc, $dil, $img, $sizes, $short, $long, $wcId]) {
            if ($this->db->table('products')->where('slug', $slug)->countAllResults()) {
                continue;
            }
            $this->db->table('products')->insert([
                'category_id'         => $catIds[$cat],
                'name'                => $name,
                'slug'                => $slug,
                'sku'                 => 'VP-' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'short_description'   => $short,
                'long_description'    => $long,
                'usage_instructions'  => $conc ? $concentrateUse : 'Use as supplied. Follow the directions on the label.',
                'safety_info'         => $slug === 'versatile-bleach'
                    ? 'Contains sodium hypochlorite. Never mix with acids or ammonia-based products — toxic gas may be released. Use in a well-ventilated area and wear gloves. ' . $generalSafety
                    : $generalSafety,
                'badge'               => $badge,
                'is_concentrate'      => $conc ? 1 : 0,
                'dilution_min'        => $dil[0] ?? null,
                'dilution_max'        => $dil[1] ?? null,
                'image_path'          => $img ? 'https://versatileproducts.co.za/wp-content/uploads/2026/10/' . $img : null,
                'is_active'           => 1,
                'is_featured'         => $badge === 'Bestseller' ? 1 : 0,
                'low_stock_threshold' => 5,
                'external_id'         => $wcId,
                'created_at'          => date('Y-m-d H:i:s', strtotime('-' . (count($products) - $i) . ' days')),
                'updated_at'          => $now,
            ]);
            $pid = (int) $this->db->insertID();
            $this->db->table('product_variant_types')->insert(['product_id' => $pid, 'type' => 'size', 'sort_order' => 0]);
            $vt = (int) $this->db->insertID();
            foreach ($sizes as $j => [$label, $price]) {
                $litres = Catalog::litresFromLabel($label);
                $this->db->table('product_variant_options')->insert([
                    'variant_type_id' => $vt,
                    'label'           => $label,
                    'price'           => $price,
                    'sku'             => 'VP-' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT) . '-' . strtoupper(str_replace('.', '', $label)),
                    'stock_qty'       => $litres >= 20 ? 40 : 150,
                    'litres'          => $litres,
                    'sort_order'      => $j,
                ]);
            }
        }

        // ---------------- shipping zones (placeholder rates — confirm with courier) ----------------
        $zones = [
            ['Gauteng', 95, 2500, 1, 2], ['Western Cape', 220, null, 2, 4], ['KwaZulu-Natal', 195, null, 2, 4],
            ['Eastern Cape', 235, null, 3, 5], ['Free State', 185, null, 2, 4], ['Limpopo', 195, null, 2, 4],
            ['Mpumalanga', 165, null, 2, 3], ['North West', 165, null, 2, 3], ['Northern Cape', 260, null, 3, 6],
        ];
        foreach ($zones as [$prov, $rate, $free, $min, $max]) {
            if (! $this->db->table('shipping_zones')->where('province', $prov)->countAllResults()) {
                $this->db->table('shipping_zones')->insert(['province' => $prov, 'rate' => $rate, 'free_threshold' => $free, 'eta_min_days' => $min, 'eta_max_days' => $max, 'is_active' => 1]);
            }
        }

        // ---------------- coupons ----------------
        foreach ([
            ['WELCOME10', '10% off your first order over R500', 'percent', 10, 500, null, 1],
            ['FREESHIP', 'Free delivery on any order over R1,000', 'free_shipping', 0, 1000, null, null],
        ] as [$code, $desc, $type, $value, $min, $max, $per]) {
            if (! $this->db->table('coupons')->where('code', $code)->countAllResults()) {
                $this->db->table('coupons')->insert([
                    'code' => $code, 'description' => $desc, 'type' => $type, 'value' => $value, 'min_spend' => $min,
                    'max_uses' => $max, 'per_customer_limit' => $per, 'used_count' => 0, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }

        // ---------------- first administrator ----------------
        if (! $this->db->table('users')->where('role', 'admin')->countAllResults()) {
            self::$adminPassword = bin2hex(random_bytes(8));
            $this->db->table('users')->insert([
                'role' => 'admin', 'first_name' => 'Store', 'last_name' => 'Admin', 'email' => 'admin@versatileproducts.co.za',
                'password_hash' => password_hash(self::$adminPassword, PASSWORD_DEFAULT), 'is_active' => 1,
                'account_status' => 'none', 'created_at' => $now, 'updated_at' => $now,
            ]);
            if (is_cli()) {
                \CodeIgniter\CLI\CLI::write('Admin password (shown once): ' . self::$adminPassword, 'yellow');
            }
        }
    }
}
