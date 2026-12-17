<?php

namespace App\Controllers\Admin;

use App\Models\ReviewModel;

class ReviewsController extends AdminController
{
    public function index()
    {
        $status = $this->request->getGet('status') ?? 'pending';
        $b = db_connect()->table('reviews r')->select('r.*, p.name AS product_name, p.slug')->join('products p', 'p.id = r.product_id')->orderBy('r.id', 'DESC');
        if ($status !== 'all') {
            $b->where('r.status', $status);
        }
        return $this->render('reviews', ['title' => 'Reviews', 'reviews' => $b->limit(200)->get()->getResultArray(), 'status' => $status]);
    }

    public function moderate(int $id)
    {
        $action = (string) $this->request->getPost('action');
        $m = model(ReviewModel::class);
        if ($action === 'delete') {
            $m->delete($id);
        } elseif (in_array($action, ['approved', 'rejected', 'pending'], true)) {
            $m->update($id, ['status' => $action]);
        }
        log_activity('review.' . $action, 'review', $id);
        return redirect()->back()->with('success', 'Review ' . ($action === 'delete' ? 'deleted' : $action) . '.');
    }
}
