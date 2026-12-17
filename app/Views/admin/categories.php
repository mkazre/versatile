<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php $e = $edit ?? []; $icons = ['box', 'spray', 'shield', 'wrench', 'utensils', 'hand', 'droplet', 'flask', 'sparkles', 'home', 'building', 'truck']; ?>
<div class="two-col">
  <div class="panel">
    <div class="panel-h"><h3>All categories</h3></div>
    <table class="table">
      <thead><tr><th>Order</th><th>Category</th><th>Products</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($categories as $c): ?>
        <tr><td><?= (int) $c['sort_order'] ?></td><td><div class="flex"><span class="avatar" style="background:var(--brand-50);color:var(--brand)"><?= icon($c['icon'] ?: 'box', 16) ?></span><div><strong><?= esc($c['name']) ?></strong><div class="xs muted">/shop/category/<?= esc($c['slug']) ?></div></div></div></td>
        <td><a href="<?= site_url('admin/products?category=' . $c['id']) ?>"><?= (int) $c['product_count'] ?></a></td>
        <td><?= $c['is_active'] ? '<span class="badge badge-green">Visible</span>' : '<span class="badge badge-grey">Hidden</span>' ?></td>
        <td class="text-right nowrap"><a class="btn btn-soft btn-xs" href="?edit=<?= $c['id'] ?>">Edit</a>
          <form action="<?= site_url('admin/categories/' . $c['id'] . '/delete') ?>" method="post" style="display:inline" data-confirm="Delete this category?"><?= csrf_field() ?><button class="btn btn-danger btn-xs" type="submit">Delete</button></form></td></tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <form class="panel" action="<?= site_url('admin/categories') ?>" method="post">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) ($e['id'] ?? 0) ?>">
    <div class="panel-h"><h3><?= $e ? 'Edit category' : 'Add category' ?></h3></div>
    <div class="panel-b">
      <div class="field"><label>Name</label><input class="input" name="name" value="<?= esc(old('name', $e['name'] ?? ''), 'attr') ?>" required></div>
      <div class="field"><label>Slug</label><input class="input" name="slug" value="<?= esc(old('slug', $e['slug'] ?? ''), 'attr') ?>" placeholder="auto"></div>
      <div class="field"><label>Description</label><textarea class="textarea" name="description" rows="3"><?= esc(old('description', $e['description'] ?? '')) ?></textarea></div>
      <div class="form-row">
        <div class="field"><label>Icon</label><select class="select" name="icon"><?php foreach ($icons as $i): ?><option <?= ($e['icon'] ?? 'box') === $i ? 'selected' : '' ?>><?= $i ?></option><?php endforeach ?></select></div>
        <div class="field"><label>Sort order</label><input class="input" type="number" name="sort_order" value="<?= (int) ($e['sort_order'] ?? 0) ?>"></div>
      </div>
      <label class="switch">Visible in store <input type="checkbox" name="is_active" value="1" <?= ($e['is_active'] ?? 1) ? 'checked' : '' ?>></label>
      <div class="flex mt-2"><button class="btn btn-primary" type="submit">Save</button><?php if ($e): ?><a class="btn btn-ghost" href="<?= site_url('admin/categories') ?>">Cancel</a><?php endif ?></div>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
