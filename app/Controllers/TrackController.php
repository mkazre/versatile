<?php

namespace App\Controllers;

use App\Models\OrderHistoryModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;

/** Public order tracking by order number + email (no account needed). */
class TrackController extends BaseController
{
    public function index()
    {
        return $this->page('pages/track', ['meta_title' => 'Track your order | ' . setting('store_name')]);
    }

    public function lookup()
    {
        $throttler = service('throttler');
        if (! $throttler->check('track-' . md5($this->request->getIPAddress()), 15, MINUTE * 10)) {
            return redirect()->back()->with('error', 'Too many lookups. Please wait a few minutes.');
        }
        $number = strtoupper(trim((string) $this->request->getPost('order_number')));
        $email  = strtolower(trim((string) $this->request->getPost('email')));
        $order  = model(OrderModel::class)->where('order_number', $number)->where('email', $email)->first();
        if (! $order) {
            return redirect()->back()->withInput()->with('error', "We couldn't find an order with that number and email address.");
        }
        return $this->page('pages/track', [
            'order'   => $order,
            'items'   => model(OrderItemModel::class)->where('order_id', $order['id'])->findAll(),
            'history' => model(OrderHistoryModel::class)->where('order_id', $order['id'])->orderBy('id', 'ASC')->findAll(),
            'meta_title' => 'Order ' . $order['order_number'] . ' | ' . setting('store_name'),
        ]);
    }
}
