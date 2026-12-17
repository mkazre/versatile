<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * OPTIONAL demo data for development/staging only: sample customers, ~45 orders over
 * the last 60 days and some reviews so the dashboard, reports and account pages
 * have something to show. Do NOT run on production.
 *   php spark db:seed DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run()
    {
        if (ENVIRONMENT === 'production') {
            echo "DemoSeeder refused to run in production.\n";
            return;
        }
        mt_srand(2026);
        $now = date('Y-m-d H:i:s');

        $customers = [
            ['Thandi', 'Mokoena', 'thandi@example.com', 'Mokoena Facilities', '4123456789', 'approved', 15000],
            ['Pieter', 'van Wyk', 'pieter@example.com', 'Karoo Lodge', null, 'none', 0],
            ['Aisha', 'Patel', 'aisha@example.com', 'Spice Route Kitchens', '4987654321', 'pending', 0],
            ['Sipho', 'Dlamini', 'sipho@example.com', null, null, 'none', 0],
        ];
        $userIds = [];
        foreach ($customers as [$f, $l, $e, $co, $vat, $acct, $limit]) {
            $row = $this->db->table('users')->where('email', $e)->get()->getRowArray();
            if ($row) {
                $userIds[] = (int) $row['id'];
                continue;
            }
            $this->db->table('users')->insert([
                'role' => 'customer', 'first_name' => $f, 'last_name' => $l, 'email' => $e, 'company' => $co, 'vat_number' => $vat,
                'phone' => '082 555 ' . mt_rand(1000, 9999), 'password_hash' => password_hash('Customer@2026', PASSWORD_DEFAULT),
                'account_status' => $acct, 'credit_limit' => $limit, 'is_active' => 1, 'created_at' => date('Y-m-d H:i:s', strtotime('-' . mt_rand(30, 90) . ' days')), 'updated_at' => $now,
            ]);
            $uid = (int) $this->db->insertID();
            $userIds[] = $uid;
            $this->db->table('addresses')->insert([
                'user_id' => $uid, 'label' => 'Head office', 'recipient' => "$f $l", 'company' => $co, 'phone' => '082 555 0000',
                'line1' => mt_rand(1, 200) . ' Main Road', 'city' => ['Johannesburg', 'Pretoria', 'Cape Town', 'Durban'][mt_rand(0, 3)],
                'province' => ['Gauteng', 'Gauteng', 'Western Cape', 'KwaZulu-Natal'][mt_rand(0, 3)], 'postal_code' => (string) mt_rand(1000, 9999),
                'is_default' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        if ($this->db->table('orders')->countAllResults() > 0) {
            echo "Orders already exist — skipping demo orders.\n";
            return;
        }

        $options = $this->db->table('product_variant_options o')
            ->select('o.id, o.label, o.price, o.sku, p.id AS product_id, p.name')
            ->join('product_variant_types t', 't.id = o.variant_type_id')->join('products p', 'p.id = t.product_id')
            ->where('o.price IS NOT NULL')->get()->getResultArray();
        $statuses = ['completed', 'completed', 'completed', 'delivered', 'shipped', 'processing', 'processing', 'awaiting_payment', 'cancelled'];
        $methods  = ['payfast', 'payfast', 'eft', 'account'];

        for ($n = 0; $n < 45; $n++) {
            $uidx    = mt_rand(0, count($customers));  // last index = guest
            $isGuest = $uidx === count($customers);
            $c       = $isGuest ? ['Guest', 'Buyer', 'guest' . $n . '@example.com', null, null] : $customers[$uidx];
            $created = date('Y-m-d H:i:s', strtotime('-' . mt_rand(0, 59) . ' days -' . mt_rand(0, 23) . ' hours'));
            $status  = $statuses[mt_rand(0, count($statuses) - 1)];
            $method  = $methods[mt_rand(0, 3)];
            $lines   = [];
            $subtotal = 0;
            foreach ((array) array_rand($options, mt_rand(1, 4)) as $k) {
                $o = $options[$k];
                $qty = mt_rand(1, 8);
                $lines[] = [$o, $qty];
                $subtotal += $o['price'] * $qty;
            }
            $ship  = $subtotal >= 2500 ? 0 : 95;
            $total = round($subtotal + $ship, 2);
            $this->db->table('orders')->insert([
                'order_number' => 'TMP' . $n, 'user_id' => $isGuest ? null : $userIds[$uidx], 'guest_token' => bin2hex(random_bytes(24)),
                'status' => $status, 'payment_method' => $method,
                'payment_status' => in_array($status, ['awaiting_payment', 'cancelled'], true) || $method === 'account' && $status !== 'completed' ? 'unpaid' : 'paid',
                'email' => $c[2], 'phone' => '082 555 1234', 'first_name' => $c[0], 'last_name' => $c[1], 'company' => $c[3],
                'ship_line1' => '12 Industrial Road', 'ship_city' => 'Johannesburg', 'ship_province' => 'Gauteng', 'ship_postal_code' => '2001',
                'delivery_method' => 'delivery', 'subtotal' => round($subtotal, 2), 'shipping_total' => $ship,
                'vat_total' => round($total * 15 / 115, 2), 'grand_total' => $total, 'prices_incl_vat' => 1,
                'created_at' => $created, 'updated_at' => $created, 'paid_at' => $status === 'awaiting_payment' ? null : $created,
            ]);
            $oid = (int) $this->db->insertID();
            $this->db->table('orders')->where('id', $oid)->update(['order_number' => 'VP-' . str_pad((string) (10000 + $oid), 6, '0', STR_PAD_LEFT)]);
            foreach ($lines as [$o, $qty]) {
                $this->db->table('order_items')->insert([
                    'order_id' => $oid, 'product_id' => $o['product_id'], 'variant_option_ids' => (string) $o['id'], 'product_name' => $o['name'],
                    'variant_label' => $o['label'], 'sku' => $o['sku'], 'unit_price' => $o['price'], 'qty' => $qty, 'line_total' => round($o['price'] * $qty, 2),
                ]);
            }
            $this->db->table('order_status_history')->insert(['order_id' => $oid, 'status' => 'pending', 'note' => 'Order placed.', 'created_at' => $created]);
            if ($status !== 'pending') {
                $this->db->table('order_status_history')->insert(['order_id' => $oid, 'status' => $status, 'note' => null, 'is_customer_note' => 1, 'created_at' => date('Y-m-d H:i:s', strtotime($created . ' +1 day'))]);
            }
        }

        // Reviews
        $reviews = [
            ['general-purpose-cleaner', 'Thandi M.', 5, 'Our go-to for all 6 sites', 'Dilutes well and the 25L drum lasts our cleaning team a full month. Consistent quality every order.'],
            ['versatile-all-purpose-cleaner', 'Pieter v.W.', 5, 'Great value', 'Switched the lodge over from three different products to this one. Guests have noticed the difference.'],
            ['degreaser-regular', 'Aisha P.', 4, 'Cuts kitchen grease fast', 'Works brilliantly on extractor hoods at 1:10. Would love a trigger-spray 750ml option.'],
            ['dish-washing-liquid-regular', 'Sipho D.', 5, 'Lasts ages', 'Thick, a little goes a long way. Ordering the 20L next time.'],
            ['pine-gel', 'Thandi M.', 4, 'Clings well', 'Good on ablution floors. Strong pine scent, which our staff like.'],
        ];
        foreach ($reviews as [$slug, $name, $rating, $title, $body]) {
            $p = $this->db->table('products')->where('slug', $slug)->get()->getRowArray();
            if ($p) {
                $this->db->table('reviews')->insert([
                    'product_id' => $p['id'], 'name' => $name, 'rating' => $rating, 'title' => $title, 'body' => $body,
                    'is_verified' => 1, 'status' => 'approved', 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
        $p = $this->db->table('products')->where('slug', 'hair-shampoo')->get()->getRowArray();
        if ($p) {
            $this->db->table('reviews')->insert(['product_id' => $p['id'], 'name' => 'New reviewer', 'email' => 'reviewer@example.com', 'rating' => 4,
                'title' => 'Good for our gym', 'body' => 'Pleasant scent, members happy. Awaiting moderation demo.', 'status' => 'pending', 'created_at' => $now, 'updated_at' => $now]);
        }

        $this->db->table('contact_submissions')->insert(['name' => 'Lerato Khumalo', 'email' => 'lerato@example.com', 'phone' => '083 000 1111',
            'company' => 'Khumalo Schools Trust', 'topic' => 'Dosing plan', 'message' => 'We run 4 schools in Soweto and want a monthly supply + dosing plan. Can someone call me?', 'created_at' => $now]);
    }
}
