<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
  <div class="panel-h">
    <form class="filters-bar" method="get">
      <input class="input" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search name or SKU…">
      <select class="select" name="category" data-autosubmit><option value="">All categories</option><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach ?></select>
      <select class="select" name="status" data-autosubmit><?php foreach (['' => 'Any status', 'active' => 'Active', 'draft' => 'Hidden / draft', 'oos' => 'Out of stock'] as $k => $v): ?><option value="<?= $k ?>" <?= $st === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach ?></select>
      <button class="btn btn-soft btn-sm" type="submit"><?= icon('search', 14) ?> Filter</button>
    </form>
    <div class="flex"><a class="btn btn-ghost btn-sm" href="<?= site_url('admin/import') ?>"><?= icon('upload', 14) ?> Import</a><a class="btn btn-primary btn-sm" href="<?= site_url('admin/products/new') ?>"><?= icon('plus', 15) ?> Add product</a></div>
  </div>
  <form action="<?= site_url('admin/products/bulk') ?>" method="post" id="bulk-form">
    <?= csrf_field() ?>
    <div class="bulk-bar" id="bulk-bar"><strong><span id="bulk-n">0</span> selected</strong>
      <select class="select input-sm" name="action" style="width:auto"><option value="activate">Show in store</option><option value="deactivate">Hide from store</option><option value="feature">Mark featured</option><option value="unfeature">Remove featured</option></select>
      <button class="btn btn-primary btn-xs" type="submit">Apply</button></div>
    <div class="table-wrap" style="border:0;border-radius:0">
      <table class="table">
        <thead><tr><th style="width:30px"><input type="checkbox" id="chk-all" aria-label="Select all"></th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Sold</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><input type="checkbox" name="ids[]" value="<?= $p['id'] ?>" class="chk" aria-label="Select <?= esc($p['name'], 'attr') ?>"></td>
            <td><div class="flex"><?= product_img($p['image_path'], '', 'thumb') ?><div><a href="<?= site_url('admin/products/' . $p['id'] . '/edit') ?>"><strong><?= esc($p['name']) ?></strong></a><div class="xs muted"><?= esc($p['sku'] ?: '—') ?> · <?= $p['option_count'] ?> option<?= $p['option_count'] === 1 ? '' : 's' ?><?= $p['is_featured'] ? ' · ★ Featured' : '' ?></div></div></div></td>
            <td class="muted"><?= esc($p['category_name']) ?></td>
            <td class="nowrap"><?= esc($p['from_label']) ?></td>
            <td><?php if ($p['stock_total'] === null): ?><span class="muted">Not tracked</span><?php elseif (! $p['in_stock']): ?><span class="badge badge-red">Out of stock</span><?php else: ?><?= number_format($p['stock_total']) ?> units<?php endif ?></td>
            <td><?= (int) $p['units_sold'] ?></td>
            <td><?= $p['is_active'] ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-grey">Hidden</span>' ?><?= $p['badge'] ? ' <span class="badge badge-brand">' . esc($p['badge']) . '</span>' : '' ?></td>
            <td class="text-right nowrap">
              <a class="btn btn-ghost btn-xs" href="<?= $p['url'] ?>" target="_blank" title="View in store"><?= icon('eye', 14) ?></a>
              <a class="btn btn-soft btn-xs" href="<?= site_url('admin/products/' . $p['id'] . '/edit') ?>"><?= icon('edit', 13) ?> Edit</a>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (! $products): ?><tr><td colspan="8" class="empty-sm">No products found.</td></tr><?php endif ?>
        </tbody>
      </table>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(function () {
  const all = document.getElementById('chk-all'), boxes = [...document.querySelectorAll('.chk')], bar = document.getElementById('bulk-bar');
  const sync = () => { const n = boxes.filter((b) => b.checked).length; document.getElementById('bulk-n').textContent = n; bar.classList.toggle('on', n > 0); };
  all.addEventListener('change', () => { boxes.forEach((b) => b.checked = all.checked); sync(); });
  boxes.forEach((b) => b.addEventListener('change', sync));
})();
</script>
<?= $this->endSection() ?>
