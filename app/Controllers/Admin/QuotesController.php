<?php

namespace App\Controllers\Admin;

use App\Libraries\Mailer;
use App\Models\QuoteModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class QuotesController extends AdminController
{
    public function index()
    {
        $m = model(QuoteModel::class);
        if ($s = $this->request->getGet('status')) {
            $m->where('status', $s);
        }
        return $this->render('quotes/index', ['title' => 'Quotes', 'quotes' => $m->orderBy('id', 'DESC')->findAll(200), 'status' => $s]);
    }

    public function show(int $id)
    {
        $q = model(QuoteModel::class)->find($id);
        if (! $q) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->render('quotes/show', ['title' => 'Quote ' . $q['quote_number'], 'q' => $q, 'items' => json_decode($q['items'] ?? '[]', true) ?: []]);
    }

    public function update(int $id)
    {
        $q = model(QuoteModel::class)->find($id);
        if (! $q) {
            throw PageNotFoundException::forPageNotFound();
        }
        $status = (string) $this->request->getPost('status');
        $data = [
            'status'       => in_array($status, ['new', 'sent', 'accepted', 'declined'], true) ? $status : $q['status'],
            'quoted_total' => $this->request->getPost('quoted_total') !== '' ? (float) $this->request->getPost('quoted_total') : null,
            'admin_notes'  => trim((string) $this->request->getPost('admin_notes')) ?: null,
            'valid_until'  => $this->request->getPost('valid_until') ? $this->request->getPost('valid_until') . ' 23:59:59' : $q['valid_until'],
        ];
        if ($this->request->getPost('send')) {
            $data['status'] = 'sent';
        }
        model(QuoteModel::class)->update($id, $data);
        if ($this->request->getPost('send')) {
            $q = model(QuoteModel::class)->find($id);
            Mailer::send($q['email'], 'Your quote ' . $q['quote_number'] . ' from ' . setting('store_name'), 'quote_sent', ['q' => $q, 'items' => json_decode($q['items'] ?? '[]', true) ?: []]);
        }
        log_activity('quote.update', 'quote', $id, $data['status']);
        return redirect()->to('admin/quotes/' . $id)->with('success', $this->request->getPost('send') ? 'Quote emailed to customer.' : 'Quote saved.');
    }
}
