<?php

namespace App\Controllers\Admin;

/** Stock levels for every sellable variant, with bulk adjust + back-in-stock requests. */
class InventoryController extends AdminController
{
    public function index()
    {
        $db = db_connect();
        $b = $db->table('product_variant_options o')
            ->select('o.id, o.label, o.sku, o.stock_qty, o.price, t.type, p.id AS product_id, p.name, p.low_stock_threshold, p.is_active')
            ->join('product_variant_types t', 't.id = o.variant_type_id')->join('products p', 'p.id = t.product_id')
            ->whereIn('t.type', ['size', 'pack'])->orderBy('p.name')->orderBy('o.sort_order');
        $filter = (string) $this->request->getGet('filter');
        if ($filter === 'low') {
            $b->where('o.stock_qty IS NOT NULL')->where('o.stock_qty <= p.low_stock_threshold', null, false);
        } elseif ($filter === 'out') {
            $b->where('o.stock_qty <=', 0);
        } elseif ($filter === 'untracked') {
            $b->where('o.stock_qty', null);
        }
        if ($q = trim((string) $this->request->getGet('q'))) {
            $b->groupStart()->like('p.name', $q)->orLike('o.sku', $q)->groupEnd();
        }
        return $this->render('inventory', [
            'title' => 'Inventory',
            'rows' => $b->get()->getResultArray(),
            'filter' => $filter, 'q' => $q,
            'alerts' => $db->table('stock_notifications s')->select('s.*, p.name')->join('products p', 'p.id = s.product_id')
                ->where('s.notified_at', null)->orderBy('s.id', 'DESC')->limit(50)->get()->getResultArray(),
        ]);
    }

    /** stock[optionId] = absolute new value (blank = untracked). */
    public function update()
    {
        $db = db_connect();
        $changed = 0;
        foreach ((array) $this->request->getPost('stock') as $optId => $val) {
            $optId = (int) $optId;
            $row = $db->table('product_variant_options o')->select('o.stock_qty, t.product_id')
                ->join('product_variant_types t', 't.id = o.variant_type_id')->where('o.id', $optId)->get()->getRowArray();
            if (! $row) {
                continue;
            }
            $new = trim((string) $val) === '' ? null : (int) $val;
            $old = $row['stock_qty'] === null ? null : (int) $row['stock_qty'];
            if ($new === $old) {
                continue;
            }
            $db->table('product_variant_options')->where('id', $optId)->update(['stock_qty' => $new]);
            $changed++;
            // Fire back-in-stock emails when going from 0 to available
            if (($old === null || $old <= 0) && $new !== null && $new > 0) {
                $this->notify((int) $row['product_id'], $optId);
            }
        }
        log_activity('inventory.update', 'inventory', null, $changed . ' variants');
        return redirect()->back()->with('success', $changed . ' stock level' . ($changed === 1 ? '' : 's') . ' updated.');
    }

    private function notify(int $productId, int $optId): void
    {
        $db = db_connect();
        $rows = $db->table('stock_notifications')->where('product_id', $productId)->where('notified_at', null)
            ->groupStart()->where('variant_option_id', $optId)->orWhere('variant_option_id', null)->groupEnd()->get()->getResultArray();
        $p = $rows ? $this->catalog->find($productId) : null;
        foreach ($rows as $r) {
            if ($p) {
                \App\Libraries\Mailer::send($r['email'], $p['name'] . ' is back in stock', 'back_in_stock', ['product' => $p]);
            }
            $db->table('stock_notifications')->where('id', $r['id'])->update(['notified_at' => now_dt()]);
        }
    }
}
