<?php

namespace App\Controllers;

class CartController extends BaseController
{
    public function index()
    {
        return $this->page('cart/index', [
            'sum'        => $this->cart->summary(),
            'meta_title' => 'Your cart | ' . setting('store_name'),
        ]);
    }

    /** JSON for the slide-out mini cart. */
    public function mini()
    {
        $sum = $this->cart->summary();
        return $this->response->setJSON([
            'count' => $sum['count'],
            'html'  => view('cart/_mini', ['sum' => $sum]),
        ]);
    }

    public function add()
    {
        $pid  = (int) $this->request->getPost('product_id');
        $opts = array_filter(array_map('intval', (array) ($this->request->getPost('options') ?? [])));
        $qty  = max(1, min(9999, (int) ($this->request->getPost('qty') ?: 1)));
        [$ok, $msg] = $this->cart->add($pid, $opts, $qty);
        if ($this->request->getPost('buy_now') && $ok) {
            return redirect()->to('checkout');
        }
        return $this->respond($ok, $msg, ['open_cart' => $ok]);
    }

    /** Bulk add (quick order pad, kit builder, lists). items[i][product_id|option_id|qty] */
    public function addMany()
    {
        $added = 0;
        $errors = [];
        foreach ((array) $this->request->getPost('items') as $it) {
            $qty = (int) ($it['qty'] ?? 0);
            if ($qty <= 0) {
                continue;
            }
            $opts = array_filter(array_map('intval', explode(',', (string) ($it['options'] ?? ''))));
            [$ok, $msg] = $this->cart->add((int) ($it['product_id'] ?? 0), $opts, min(9999, $qty));
            $ok ? $added++ : $errors[] = $msg;
        }
        if (! $added) {
            return $this->respond(false, $errors ? implode(' ', $errors) : 'Enter a quantity for at least one product.');
        }
        $msg = $added . ' product line' . ($added > 1 ? 's' : '') . ' added to your cart.' . ($errors ? ' ' . implode(' ', $errors) : '');
        return $this->respond(true, $msg, ['open_cart' => true], site_url('cart'));
    }

    public function update()
    {
        $key = (string) $this->request->getPost('key');
        $qty = (int) $this->request->getPost('qty');
        $this->cart->update($key, $qty);
        return $this->summaryResponse('Cart updated.');
    }

    public function remove()
    {
        $this->cart->remove((string) $this->request->getPost('key'));
        return $this->summaryResponse('Item removed.');
    }

    public function removeBundle()
    {
        $this->cart->removeBundle((string) $this->request->getPost('bundle'));
        return $this->summaryResponse('Bundle removed.');
    }

    public function clear()
    {
        $this->cart->clear();
        return redirect()->to('cart')->with('success', 'Your cart has been cleared.');
    }

    public function coupon()
    {
        [$ok, $msg] = $this->cart->applyCoupon((string) $this->request->getPost('code'));
        return $this->summaryResponse($msg, $ok);
    }

    public function removeCoupon()
    {
        $this->cart->removeCoupon();
        return $this->summaryResponse('Promo code removed.');
    }

    /** Province / delivery-method estimator. */
    public function shipping()
    {
        $this->cart->setShipping($this->request->getPost('province'), (string) $this->request->getPost('method'));
        return $this->summaryResponse('Delivery estimate updated.');
    }

    private function summaryResponse(string $msg, bool $ok = true)
    {
        if ($this->wantsJson()) {
            $sum = $this->cart->summary();
            return $this->response->setJSON([
                'ok'         => $ok,
                'message'    => $msg,
                'cart_count' => $sum['count'],
                'html'       => view('cart/_body', ['sum' => $sum]),
            ]);
        }
        return redirect()->to('cart')->with($ok ? 'success' : 'error', $msg);
    }
}
