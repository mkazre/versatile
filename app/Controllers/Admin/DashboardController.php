<?php

namespace App\Controllers\Admin;

class DashboardController extends AdminController
{
    public function index()
    {
        $db   = db_connect();
        $live = static fn ($b) => $b->whereNotIn('status', ['cancelled', 'refunded']);
        $from30 = date('Y-m-d 00:00:00', strtotime('-29 days'));
        $from60 = date('Y-m-d 00:00:00', strtotime('-59 days'));

        $rev30  = (float) $live($db->table('orders')->selectSum('grand_total')->where('created_at >=', $from30))->get()->getRow()->grand_total;
        $revPrev = (float) $live($db->table('orders')->selectSum('grand_total')->where('created_at >=', $from60)->where('created_at <', $from30))->get()->getRow()->grand_total;
        $ord30  = $live($db->table('orders')->where('created_at >=', $from30))->countAllResults();
        $ordPrev = $live($db->table('orders')->where('created_at >=', $from60)->where('created_at <', $from30))->countAllResults();

        // Daily revenue for the chart
        $daily = [];
        for ($i = 29; $i >= 0; $i--) {
            $daily[date('Y-m-d', strtotime("-$i days"))] = 0.0;
        }
        foreach ($live($db->table('orders')->select('DATE(created_at) AS d, SUM(grand_total) AS t', false)->where('created_at >=', $from30))
            ->groupBy('d')->get()->getResultArray() as $r) {
            if (isset($daily[$r['d']])) {
                $daily[$r['d']] = (float) $r['t'];
            }
        }

        $top = $db->table('order_items oi')->select('oi.product_name, SUM(oi.qty) AS units, SUM(oi.line_total) AS revenue')
            ->join('orders o', 'o.id = oi.order_id')->whereNotIn('o.status', ['cancelled', 'refunded'])->where('o.created_at >=', $from30)
            ->groupBy('oi.product_name')->orderBy('revenue', 'DESC')->limit(6)->get()->getResultArray();

        $lowStock = $db->table('product_variant_options o')->select('o.id, o.label, o.stock_qty, p.name, p.id AS product_id, p.low_stock_threshold')
            ->join('product_variant_types t', 't.id = o.variant_type_id')->join('products p', 'p.id = t.product_id')
            ->where('o.stock_qty IS NOT NULL')->where('o.stock_qty <= p.low_stock_threshold', null, false)->where('p.is_active', 1)
            ->orderBy('o.stock_qty')->limit(8)->get()->getResultArray();

        return $this->render('dashboard', [
            'title'    => 'Dashboard',
            'rev30'    => $rev30, 'revPrev' => $revPrev, 'ord30' => $ord30, 'ordPrev' => $ordPrev,
            'aov'      => $ord30 ? $rev30 / $ord30 : 0,
            'customers' => $db->table('users')->where('role', 'customer')->countAllResults(),
            'newCustomers' => $db->table('users')->where('role', 'customer')->where('created_at >=', $from30)->countAllResults(),
            'daily'    => $daily,
            'top'      => $top,
            'recent'   => $db->table('orders')->orderBy('id', 'DESC')->limit(8)->get()->getResultArray(),
            'lowStock' => $lowStock,
            'byStatus' => array_column($db->table('orders')->select('status, COUNT(*) AS c')->groupBy('status')->get()->getResultArray(), 'c', 'status'),
            'pendingPay' => (float) $db->table('orders')->selectSum('grand_total')->where('payment_status', 'unpaid')->whereNotIn('status', ['cancelled', 'refunded'])->get()->getRow()->grand_total,
            'quotes'   => $db->table('quotes')->where('status', 'new')->orderBy('id', 'DESC')->limit(5)->get()->getResultArray(),
            'pendingAccounts' => $db->table('users')->where('account_status', 'pending')->get()->getResultArray(),
            'alerts'   => $db->table('stock_notifications')->where('notified_at', null)->countAllResults(),
        ]);
    }
}
