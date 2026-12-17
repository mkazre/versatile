<?php

namespace App\Controllers\Admin;

use App\Libraries\Mailer;
use App\Libraries\OrderService;
use App\Models\OrderHistoryModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrdersController extends AdminController
{
    private function filtered()
    {
        $m = model(OrderModel::class);
        $g = $this->request->getGet();
        if (! empty($g['q'])) {
            $q = trim($g['q']);
            $m->groupStart()->like('order_number', $q)->orLike('email', $q)->orLike('first_name', $q)->orLike('last_name', $q)
                ->orLike('company', $q)->orLike('po_number', $q)->orLike('phone', $q)->groupEnd();
        }
        if (! empty($g['status'])) {
            $m->where('status', $g['status']);
        }
        if (! empty($g['payment'])) {
            $m->where('payment_status', $g['payment']);
        }
        if (! empty($g['method'])) {
            $m->where('payment_method', $g['method']);
        }
        if (! empty($g['from'])) {
            $m->where('created_at >=', $g['from'] . ' 00:00:00');
        }
        if (! empty($g['to'])) {
            $m->where('created_at <=', $g['to'] . ' 23:59:59');
        }
        return $m->orderBy('id', 'DESC');
    }

    public function index()
    {
        $m = $this->filtered();
        $orders = $m->paginate(25);
        return $this->render('orders/index', [
            'title' => 'Orders', 'orders' => $orders, 'pager' => $m->pager, 'g' => $this->request->getGet(),
            'counts' => array_column(db_connect()->table('orders')->select('status, COUNT(*) AS c')->groupBy('status')->get()->getResultArray(), 'c', 'status'),
        ]);
    }

    public function export()
    {
        $rows = $this->filtered()->findAll(10000);
        return $this->csv('orders-' . date('Ymd-His') . '.csv',
            ['Order', 'Date', 'Status', 'Payment status', 'Method', 'Customer', 'Company', 'VAT no', 'PO', 'Email', 'Phone', 'Province', 'Subtotal', 'Volume disc', 'Coupon disc', 'Coupon', 'Shipping', 'VAT', 'Total'],
            array_map(static fn ($o) => [
                $o['order_number'], $o['created_at'], $o['status'], $o['payment_status'], $o['payment_method'], trim($o['first_name'] . ' ' . $o['last_name']),
                $o['company'], $o['vat_number'], $o['po_number'], $o['email'], $o['phone'], $o['ship_province'], $o['subtotal'], $o['volume_discount'],
                $o['discount_total'], $o['coupon_code'], $o['shipping_total'], $o['vat_total'], $o['grand_total'],
            ], $rows));
    }

    private function order(int $id): array
    {
        $o = model(OrderModel::class)->find($id);
        if (! $o) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $o;
    }

    public function show(int $id)
    {
        $o = $this->order($id);
        $db = db_connect();
        return $this->render('orders/show', [
            'title' => 'Order ' . $o['order_number'],
            'o' => $o,
            'items' => model(OrderItemModel::class)->where('order_id', $id)->findAll(),
            'history' => $db->table('order_status_history h')->select('h.*, u.first_name AS by_name')->join('users u', 'u.id = h.created_by', 'left')
                ->where('h.order_id', $id)->orderBy('h.id', 'DESC')->get()->getResultArray(),
            'payments' => $db->table('payments')->where('order_id', $id)->orderBy('id', 'DESC')->get()->getResultArray(),
            'customer' => $o['user_id'] ? model('UserModel')->find($o['user_id']) : null,
            'prevOrders' => $db->table('orders')->where('email', $o['email'])->where('id !=', $id)->countAllResults(),
        ]);
    }

    public function status(int $id)
    {
        $o = $this->order($id);
        $status = (string) $this->request->getPost('status');
        if (! array_key_exists($status, order_statuses())) {
            return redirect()->back()->with('error', 'Unknown status.');
        }
        (new OrderService())->changeStatus($o, $status, trim((string) $this->request->getPost('note')) ?: null, (bool) $this->request->getPost('notify'));
        return redirect()->to('admin/orders/' . $id)->with('success', 'Status changed to ' . order_statuses()[$status] . '.');
    }

    public function note(int $id)
    {
        $o = $this->order($id);
        $note = trim((string) $this->request->getPost('note'));
        if ($note === '') {
            return redirect()->back();
        }
        $customer = (bool) $this->request->getPost('customer');
        (new OrderService())->history($id, 'note', $note, $customer);
        if ($customer) {
            Mailer::send($o['email'], 'A note about your order ' . $o['order_number'], 'order_status', ['order' => $o, 'note' => $note]);
        }
        return redirect()->to('admin/orders/' . $id)->with('success', $customer ? 'Note sent to customer.' : 'Private note added.');
    }

    public function tracking(int $id)
    {
        $o = $this->order($id);
        model(OrderModel::class)->update($id, [
            'courier' => trim((string) $this->request->getPost('courier')) ?: null,
            'tracking_number' => trim((string) $this->request->getPost('tracking_number')) ?: null,
        ]);
        $o = $this->order($id);
        if ($this->request->getPost('mark_shipped') && $o['tracking_number']) {
            (new OrderService())->changeStatus($o, 'shipped', 'Shipped with ' . ($o['courier'] ?: 'courier') . ', waybill ' . $o['tracking_number'] . '.', true);
        }
        log_activity('order.tracking', 'order', $id, $o['tracking_number']);
        return redirect()->to('admin/orders/' . $id)->with('success', 'Tracking details saved.');
    }

    public function markPaid(int $id)
    {
        $o = $this->order($id);
        (new OrderService())->markPaid($o, (string) ($this->request->getPost('gateway') ?: $o['payment_method']), trim((string) $this->request->getPost('reference')) ?: null, (float) $o['grand_total']);
        log_activity('order.paid', 'order', $id);
        return redirect()->to('admin/orders/' . $id)->with('success', 'Payment recorded.');
    }

    public function invoice(int $id)
    {
        $o = $this->order($id);
        return view('checkout/invoice', ['order' => $o, 'items' => model(OrderItemModel::class)->where('order_id', $id)->findAll()]);
    }
}
