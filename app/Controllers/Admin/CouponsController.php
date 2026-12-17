<?php

namespace App\Controllers\Admin;

use App\Models\CouponModel;

class CouponsController extends AdminController
{
    public function index()
    {
        return $this->render('coupons', [
            'title' => 'Coupons',
            'coupons' => model(CouponModel::class)->orderBy('id', 'DESC')->findAll(),
            'edit' => ($id = (int) $this->request->getGet('edit')) ? model(CouponModel::class)->find($id) : null,
        ]);
    }

    public function save()
    {
        $rules = [
            'code' => 'required|alpha_dash|max_length[40]', 'type' => 'required|in_list[percent,fixed,free_shipping]',
            'value' => 'permit_empty|decimal', 'min_spend' => 'permit_empty|decimal',
            'max_uses' => 'permit_empty|integer', 'per_customer_limit' => 'permit_empty|integer',
            'starts_at' => 'permit_empty|valid_date', 'expires_at' => 'permit_empty|valid_date',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $id = (int) $this->request->getPost('id');
        $p = $this->request->getPost();
        $code = strtoupper(trim($p['code']));
        $m = model(CouponModel::class);
        if ($m->where('code', $code)->where('id !=', $id)->first()) {
            return redirect()->back()->withInput()->with('error', 'Code ' . $code . ' already exists.');
        }
        if ($p['type'] === 'percent' && (float) $p['value'] > 100) {
            return redirect()->back()->withInput()->with('error', 'A percentage discount cannot exceed 100%.');
        }
        $n = static fn ($v) => $v === '' || $v === null ? null : $v;
        $data = [
            'code' => $code, 'description' => $n($p['description'] ?? ''), 'type' => $p['type'], 'value' => (float) ($p['value'] ?? 0),
            'min_spend' => (float) ($p['min_spend'] ?? 0), 'max_uses' => $n($p['max_uses'] ?? ''), 'per_customer_limit' => $n($p['per_customer_limit'] ?? ''),
            'starts_at' => $n($p['starts_at'] ?? '') ? $p['starts_at'] . ' 00:00:00' : null,
            'expires_at' => $n($p['expires_at'] ?? '') ? $p['expires_at'] . ' 23:59:59' : null,
            'is_active' => empty($p['is_active']) ? 0 : 1,
        ];
        $id ? $m->update($id, $data) : $m->insert($data);
        log_activity('coupon.save', 'coupon', $id ?: null, $code);
        return redirect()->to('admin/coupons')->with('success', 'Coupon ' . $code . ' saved.');
    }

    public function delete(int $id)
    {
        model(CouponModel::class)->delete($id);
        log_activity('coupon.delete', 'coupon', $id);
        return redirect()->to('admin/coupons')->with('success', 'Coupon deleted.');
    }
}
