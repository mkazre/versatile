<?php

namespace App\Controllers\Admin;

class ReportsController extends AdminController
{
    public function index()
    {
        $from = $this->request->getGet('from') ?: date('Y-m-d', strtotime('-29 days'));
        $to   = $this->request->getGet('to') ?: date('Y-m-d');
        $db   = db_connect();
        $range = static fn ($b, string $col = 'o.created_at') => $b->where("$col >=", $from . ' 00:00:00')->where("$col <=", $to . ' 23:59:59')->whereNotIn('o.status', ['cancelled', 'refunded']);

        $totals = $range($db->table('orders o')->select('COUNT(*) AS orders, COALESCE(SUM(grand_total),0) AS revenue, COALESCE(SUM(vat_total),0) AS vat, COALESCE(SUM(shipping_total),0) AS shipping, COALESCE(SUM(volume_discount),0) AS bulk, COALESCE(SUM(discount_total),0) AS coupons', false))->get()->getRowArray();

        $daily = [];
        for ($t = strtotime($from); $t <= strtotime($to); $t += 86400) {
            $daily[date('Y-m-d', $t)] = 0.0;
        }
        foreach ($range($db->table('orders o')->select('DATE(o.created_at) AS d, SUM(o.grand_total) AS t', false))->groupBy('d')->get()->getResultArray() as $r) {
            if (isset($daily[$r['d']])) {
                $daily[$r['d']] = (float) $r['t'];
            }
        }

        $items = static fn () => $range($db->table('order_items oi')->join('orders o', 'o.id = oi.order_id'));
        return $this->render('reports', [
            'title' => 'Reports', 'from' => $from, 'to' => $to, 'totals' => $totals, 'daily' => $daily,
            'products' => $items()->select('oi.product_name, oi.variant_label, SUM(oi.qty) AS units, SUM(oi.line_total) AS revenue')->groupBy(['oi.product_name', 'oi.variant_label'])->orderBy('revenue', 'DESC')->limit(15)->get()->getResultArray(),
            'categories' => $items()->select('c.name, SUM(oi.line_total) AS revenue, SUM(oi.qty) AS units')->join('products p', 'p.id = oi.product_id')->join('categories c', 'c.id = p.category_id')->groupBy('c.name')->orderBy('revenue', 'DESC')->get()->getResultArray(),
            'methods' => $range($db->table('orders o')->select('o.payment_method, COUNT(*) AS n, SUM(o.grand_total) AS revenue'))->groupBy('o.payment_method')->get()->getResultArray(),
            'provinces' => $range($db->table('orders o')->select("COALESCE(o.ship_province, 'Collection') AS province, COUNT(*) AS n, SUM(o.grand_total) AS revenue", false))->groupBy('province')->orderBy('revenue', 'DESC')->get()->getResultArray(),
            'customers' => $range($db->table('orders o')->select('o.email, MAX(o.company) AS company, MAX(o.first_name) AS name, COUNT(*) AS n, SUM(o.grand_total) AS revenue'))->groupBy('o.email')->orderBy('revenue', 'DESC')->limit(10)->get()->getResultArray(),
            'bundles' => $items()->select('COUNT(DISTINCT oi.order_id) AS orders, COALESCE(SUM(oi.line_total),0) AS revenue, COALESCE(SUM(oi.line_discount),0) AS discount')->where('oi.bundle_name IS NOT NULL')->get()->getRowArray(),
        ]);
    }

    public function activity()
    {
        return $this->render('activity', [
            'title' => 'Activity log',
            'rows' => db_connect()->table('activity_log a')->select('a.*, u.first_name, u.last_name')->join('users u', 'u.id = a.user_id', 'left')
                ->orderBy('a.id', 'DESC')->limit(300)->get()->getResultArray(),
        ]);
    }
}
