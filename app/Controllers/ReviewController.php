<?php

namespace App\Controllers;

use App\Libraries\Auth;
use App\Models\ReviewModel;

/** Product reviews — held for moderation; verified-buyer flag set automatically. */
class ReviewController extends BaseController
{
    public function store(int $productId)
    {
        $p = $this->catalog->find($productId);
        if (! $p || ! $p['allow_reviews']) {
            return redirect()->back()->with('error', 'Reviews are not open for this product.');
        }
        $rules = [
            'rating' => 'required|integer|greater_than[0]|less_than[6]',
            'name'   => 'required|max_length[120]',
            'email'  => 'required|valid_email',
            'title'  => 'permit_empty|max_length[150]',
            'body'   => 'required|min_length[10]|max_length[3000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to($p['url'] . '#reviews')->withInput()->with('errors', $this->validator->getErrors());
        }
        $d = $this->validator->getValidated();
        $email = strtolower($d['email']);
        if (model(ReviewModel::class)->where('product_id', $productId)->where('email', $email)->first()) {
            return redirect()->to($p['url'] . '#reviews')->with('info', 'You have already reviewed this product — thank you!');
        }
        $verified = db_connect()->table('order_items oi')->join('orders o', 'o.id = oi.order_id')
            ->where('oi.product_id', $productId)->where('o.email', $email)->whereIn('o.status', ['completed', 'delivered', 'shipped', 'processing'])
            ->countAllResults() > 0;

        model(ReviewModel::class)->insert($d + [
            'email' => $email, 'product_id' => $productId, 'user_id' => Auth::id(),
            'is_verified' => $verified ? 1 : 0, 'status' => 'pending',
        ]);
        return redirect()->to($p['url'] . '#reviews')->with('success', 'Thanks for your review! It will appear once our team has checked it.');
    }
}
