<?php

namespace App\Controllers\Admin;

use App\Libraries\Mailer;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CustomersController extends AdminController
{
    private function query()
    {
        $db = db_connect();
        $o = $db->prefixTable('orders');
        $b = $db->table('users u')->select("u.*, (SELECT COUNT(*) FROM {$o} o WHERE o.user_id = u.id) AS order_count, (SELECT COALESCE(SUM(grand_total),0) FROM {$o} o WHERE o.user_id = u.id AND o.status NOT IN ('cancelled','refunded')) AS spent", false)
            ->where('u.role', 'customer');
        $g = $this->request->getGet();
        if (! empty($g['q'])) {
            $b->groupStart()->like('u.email', $g['q'])->orLike('u.first_name', $g['q'])->orLike('u.last_name', $g['q'])->orLike('u.company', $g['q'])->groupEnd();
        }
        if (! empty($g['account'])) {
            $b->where('u.account_status', $g['account']);
        }
        return $b->orderBy('u.id', 'DESC');
    }

    public function index()
    {
        return $this->render('customers/index', ['title' => 'Customers', 'customers' => $this->query()->limit(200)->get()->getResultArray(), 'g' => $this->request->getGet()]);
    }

    public function export()
    {
        return $this->csv('customers-' . date('Ymd') . '.csv', ['ID', 'First name', 'Last name', 'Email', 'Phone', 'Company', 'VAT', 'Account', 'Credit limit', 'Orders', 'Spent', 'Marketing', 'Joined'],
            array_map(static fn ($u) => [$u['id'], $u['first_name'], $u['last_name'], $u['email'], $u['phone'], $u['company'], $u['vat_number'], $u['account_status'], $u['credit_limit'], $u['order_count'], $u['spent'], $u['marketing_opt_in'] ? 'yes' : 'no', $u['created_at']],
                $this->query()->get()->getResultArray()));
    }

    public function show(int $id)
    {
        $u = model(UserModel::class)->find($id);
        if (! $u) {
            throw PageNotFoundException::forPageNotFound();
        }
        $db = db_connect();
        return $this->render('customers/show', [
            'title' => trim($u['first_name'] . ' ' . $u['last_name']),
            'u' => $u,
            'orders' => $db->table('orders')->where('user_id', $id)->orderBy('id', 'DESC')->get()->getResultArray(),
            'addresses' => $db->table('addresses')->where('user_id', $id)->get()->getResultArray(),
            'owing' => (float) $db->table('orders')->selectSum('grand_total')->where('user_id', $id)->where('payment_method', 'account')->where('payment_status', 'unpaid')->whereNotIn('status', ['cancelled', 'refunded'])->get()->getRow()->grand_total,
        ]);
    }

    public function update(int $id)
    {
        $u = model(UserModel::class)->find($id);
        if (! $u) {
            throw PageNotFoundException::forPageNotFound();
        }
        $status = (string) $this->request->getPost('account_status');
        $data = [
            'account_status' => in_array($status, ['none', 'pending', 'approved'], true) ? $status : $u['account_status'],
            'credit_limit'   => max(0, (float) $this->request->getPost('credit_limit')),
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ];
        model(UserModel::class)->update($id, $data);
        if ($u['account_status'] !== 'approved' && $data['account_status'] === 'approved') {
            Mailer::send($u['email'], 'Your business account is approved', 'account_approved', ['user' => array_merge($u, $data)]);
        }
        log_activity('customer.update', 'user', $id, $data);
        return redirect()->back()->with('success', 'Customer updated.');
    }
}
