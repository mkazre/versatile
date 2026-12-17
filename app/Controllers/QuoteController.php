<?php

namespace App\Controllers;

use App\Libraries\Auth;
use App\Libraries\Mailer;
use App\Models\QuoteModel;

/** Request-a-quote: turns the current cart (or a free-text request) into a formal quote request. */
class QuoteController extends BaseController
{
    public function index()
    {
        return $this->page('pages/quote', [
            'sum'        => $this->cart->summary(false),
            'user'       => auth_user(),
            'meta_title' => 'Request a quote | ' . setting('store_name'),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|max_length[150]',
            'email'    => 'required|valid_email',
            'phone'    => 'required|max_length[40]',
            'company'  => 'permit_empty|max_length[150]',
            'province' => 'permit_empty|in_list[' . implode(',', provinces()) . ']',
            'message'  => 'permit_empty|max_length[5000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $d = $this->validator->getValidated();
        $sum = $this->cart->summary(false);
        if (! $sum['lines'] && trim((string) ($d['message'] ?? '')) === '') {
            return redirect()->back()->withInput()->with('error', 'Add products to your cart or describe what you need.');
        }
        $items = array_map(static fn ($l) => [
            'product_id' => $l['product_id'], 'name' => $l['name'], 'variant' => $l['variant_label'], 'sku' => $l['sku'],
            'qty' => $l['qty'], 'unit_price' => $l['unit_price'], 'line_total' => $l['line_total'], 'options' => $l['option_ids'],
        ], $sum['lines']);

        $m  = model(QuoteModel::class);
        $id = $m->insert($d + [
            'quote_number' => 'TMP-' . bin2hex(random_bytes(5)),
            'user_id'      => Auth::id(),
            'items'        => json_encode($items),
            'subtotal'     => $sum['items_after_volume'],
            'status'       => 'new',
            'valid_until'  => date('Y-m-d H:i:s', strtotime('+' . (int) setting('quote_validity_days', 14) . ' days')),
        ], true);
        $number = 'Q-' . str_pad((string) (5000 + $id), 6, '0', STR_PAD_LEFT);
        $m->update($id, ['quote_number' => $number]);
        $quote = $m->find($id);

        Mailer::admin('New quote request ' . $number . ' — ' . $d['name'], 'admin_quote', ['q' => $quote, 'items' => $items], $d['email']);
        Mailer::send($d['email'], 'Your quote request ' . $number, 'quote_ack', ['q' => $quote, 'items' => $items]);

        if ($this->request->getPost('clear_cart')) {
            $this->cart->clear();
        }
        return redirect()->to('quote')->with('quote_done', $number)
            ->with('success', "Quote request $number received. A sales consultant will send your formal quote within one business day.");
    }
}
