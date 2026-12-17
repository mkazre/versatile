<?php

namespace App\Controllers\Admin;

use App\Models\ContactModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class MessagesController extends AdminController
{
    public function index()
    {
        return $this->render('messages/index', ['title' => 'Messages', 'messages' => model(ContactModel::class)->orderBy('id', 'DESC')->findAll(300)]);
    }

    public function show(int $id)
    {
        $m = model(ContactModel::class)->find($id);
        if (! $m) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! $m['is_read']) {
            model(ContactModel::class)->update($id, ['is_read' => 1]);
        }
        return $this->render('messages/show', ['title' => 'Message from ' . $m['name'], 'm' => $m]);
    }

    public function delete(int $id)
    {
        model(ContactModel::class)->delete($id);
        return redirect()->to('admin/messages')->with('success', 'Message deleted.');
    }

    public function subscribers()
    {
        $rows = db_connect()->table('newsletter_subscribers')->orderBy('id', 'DESC')->get()->getResultArray();
        if ($this->request->getGet('export')) {
            return $this->csv('subscribers-' . date('Ymd') . '.csv', ['Email', 'Source', 'Subscribed'], array_map(static fn ($r) => [$r['email'], $r['source'], $r['created_at']], $rows));
        }
        return $this->render('messages/subscribers', ['title' => 'Newsletter subscribers', 'rows' => $rows]);
    }
}
