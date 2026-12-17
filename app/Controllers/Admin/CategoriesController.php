<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;

class CategoriesController extends AdminController
{
    public function index()
    {
        $db = db_connect();
        return $this->render('categories', [
            'title' => 'Categories',
            'categories' => $db->table('categories c')->select('c.*, (SELECT COUNT(*) FROM ' . $db->prefixTable('products') . ' p WHERE p.category_id = c.id) AS product_count', false)
                ->orderBy('c.sort_order')->orderBy('c.name')->get()->getResultArray(),
            'edit' => ($id = (int) $this->request->getGet('edit')) ? model(CategoryModel::class)->find($id) : null,
        ]);
    }

    public function save()
    {
        if (! $this->validate(['name' => 'required|max_length[120]', 'sort_order' => 'permit_empty|integer', 'icon' => 'permit_empty|alpha_dash'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $id   = (int) $this->request->getPost('id');
        $name = trim((string) $this->request->getPost('name'));
        $slug = url_title($this->request->getPost('slug') ?: $name, '-', true);
        $m    = model(CategoryModel::class);
        $dupe = $m->where('slug', $slug)->where('id !=', $id)->first();
        if ($dupe) {
            return redirect()->back()->withInput()->with('error', 'Slug “' . $slug . '” is already used.');
        }
        $data = [
            'name' => $name, 'slug' => $slug, 'description' => $this->request->getPost('description') ?: null,
            'icon' => $this->request->getPost('icon') ?: 'box', 'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];
        $id ? $m->update($id, $data) : $id = $m->insert($data, true);
        log_activity('category.save', 'category', (int) $id, $name);
        return redirect()->to('admin/categories')->with('success', 'Category saved.');
    }

    public function delete(int $id)
    {
        if (db_connect()->table('products')->where('category_id', $id)->countAllResults()) {
            return redirect()->back()->with('error', 'Move or delete the products in this category first.');
        }
        model(CategoryModel::class)->delete($id);
        log_activity('category.delete', 'category', $id);
        return redirect()->to('admin/categories')->with('success', 'Category deleted.');
    }
}
