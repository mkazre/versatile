<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="two-col">
  <form class="panel" action="<?= site_url('admin/inventory') ?>" method="post">
    <?= csrf_field() ?>
    <div class="panel-h">
      <div class="tabs-mini">
        <?php foreach (['' => 'All', 'low' => 'Low stock', 'out' => 'Out of stock', 'untracked' => 'Not tracked'] as $k => $l): ?>
          <a class="<?= $filter === $k ? 'on' : '' ?>" href="?filter=<?= $k ?>"><?= $l ?></a>
        <?php endforeach ?>
      </div>
      <button class="btn btn-primary btn-sm" type="submit"><?= icon('check', 15) ?> Save stock levels</button>
    </div>
    <table class="table">
      <thead><tr><th>Product</th><th>Option</th><th>SKU</th><th>Price</th><th>Status</th><th style="width:120px">Stock</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r):
          $st = $r['stock_qty'] === null ? null : (int) $r['stock_qty'];
          $badge = $st === null ? '<span class="badge badge-grey">Not tracked</span>' : ($st <= 0 ? '<span class="badge badge-red">Out</span>' : ($st <= $r['low_stock_threshold'] ? '<span class="badge badge-amber">Low</span>' : '<span class="badge badge-green">OK</span>')); ?>
        <tr>
          <td><a href="<?= site_url('admin/products/' . $r['product_id'] . '/edit') ?>"><strong><?= esc($r['name']) ?></strong></a><?= $r['is_active'] ? '' : ' <span class="xs muted">(hidden)</span>' ?></td>
          <td><?= esc($r['label']) ?></td><td class="muted small"><?= esc($r['sku']) ?></td><td class="nowrap"><?= $r['price'] !== null ? money($r['price']) : '—' ?></td><td><?= $badge ?></td>
          <td><input class="input input-sm" type="number" name="stock[<?= $r['id'] ?>]" value="<?= $st === null ? '' : $st ?>" placeholder="∞" aria-label="Stock for <?= esc($r['name'] . ' ' . $r['label'], 'attr') ?>"></td>
        </tr>
      <?php endforeach ?>
      <?php if (! $rows): ?><tr><td colspan="6" class="empty-sm">Nothing here.</td></tr><?php endif ?>
      </tbody>
    </table>
  </form>
  <div class="panel">
    <div class="panel-h"><h3>Back-in-stock requests</h3><span class="badge badge-blue"><?= count($alerts) ?> waiting</span></div>
    <div class="panel-b">
      <?php foreach ($alerts as $a): ?><div class="note-item"><strong><?= esc($a['name']) ?></strong><small><?= esc($a['email']) ?> · <?= time_ago($a['created_at']) ?></small></div><?php endforeach ?>
      <?php if (! $alerts): ?><div class="empty-sm">No customers waiting.</div><?php endif ?>
      <p class="hint">Customers are emailed automatically when you restock an item from zero.</p>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
