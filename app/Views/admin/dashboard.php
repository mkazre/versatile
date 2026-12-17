<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php
$delta = static function (float $now, float $prev): string {
    if ($prev <= 0) return '<span class="muted">vs previous 30 days</span>';
    $pct = ($now - $prev) / $prev * 100;
    return '<span class="' . ($pct >= 0 ? 'up' : 'down') . '">' . ($pct >= 0 ? '▲ ' : '▼ ') . number_format(abs($pct), 1) . '%</span> <span class="muted">vs previous 30 days</span>';
};
$max = max(1, max($daily));
$topMax = max(1, ...array_map(static fn ($t) => (float) $t['revenue'], $top ?: [['revenue' => 1]]));
?>
<div class="stat-grid">
  <div class="stat"><div class="l"><?= icon('chart', 15) ?> Revenue · 30 days</div><div class="n"><?= money($rev30, false) ?></div><div class="d"><?= $delta($rev30, $revPrev) ?></div></div>
  <div class="stat"><div class="l"><?= icon('package-check', 15) ?> Orders · 30 days</div><div class="n"><?= number_format($ord30) ?></div><div class="d"><?= $delta($ord30, $ordPrev) ?></div></div>
  <div class="stat"><div class="l"><?= icon('cart', 15) ?> Average order value</div><div class="n"><?= money($aov, false) ?></div><div class="d muted">Last 30 days</div></div>
  <div class="stat"><div class="l"><?= icon('users', 15) ?> Customers</div><div class="n"><?= number_format($customers) ?></div><div class="d"><span class="up">+<?= $newCustomers ?></span> <span class="muted">new in 30 days</span></div></div>
</div>

<div class="two-col">
  <div class="panel">
    <div class="panel-h"><h3>Revenue — last 30 days</h3><a href="<?= site_url('admin/reports') ?>" class="link-arrow">Full reports <?= icon('arrow-right', 13) ?></a></div>
    <div class="panel-b">
      <div class="bar-chart" role="img" aria-label="Daily revenue bar chart">
        <?php foreach ($daily as $d => $v): ?><div class="b" style="height:<?= max(1, round($v / $max * 100)) ?>%"><span><?= date('j M', strtotime($d)) ?>: <?= money($v, false) ?></span></div><?php endforeach ?>
      </div>
      <div class="chart-x"><span><?= date('j M', strtotime(array_key_first($daily))) ?></span><span><?= date('j M', strtotime(array_key_last($daily))) ?></span></div>
    </div>
  </div>
  <div class="panel">
    <div class="panel-h"><h3>Needs attention</h3></div>
    <div class="panel-b stack">
      <a class="flex between" href="<?= site_url('admin/orders?status=processing') ?>"><span><?= icon('package-check', 16) ?> Orders to fulfil</span><strong><?= (int) ($byStatus['processing'] ?? 0) ?></strong></a>
      <a class="flex between" href="<?= site_url('admin/orders?status=awaiting_payment') ?>"><span><?= icon('clock', 16) ?> Awaiting payment</span><strong><?= (int) ($byStatus['awaiting_payment'] ?? 0) ?></strong></a>
      <a class="flex between" href="<?= site_url('admin/orders?payment=unpaid') ?>"><span><?= icon('credit-card', 16) ?> Unpaid value</span><strong><?= money($pendingPay, false) ?></strong></a>
      <a class="flex between" href="<?= site_url('admin/quotes') ?>"><span><?= icon('clipboard', 16) ?> New quote requests</span><strong><?= count($quotes) ?></strong></a>
      <a class="flex between" href="<?= site_url('admin/customers?account=pending') ?>"><span><?= icon('building', 16) ?> Account applications</span><strong><?= count($pendingAccounts) ?></strong></a>
      <a class="flex between" href="<?= site_url('admin/inventory?filter=low') ?>"><span><?= icon('alert', 16) ?> Low-stock variants</span><strong><?= count($lowStock) ?></strong></a>
      <a class="flex between" href="<?= site_url('admin/inventory') ?>"><span><?= icon('bell', 16) ?> Back-in-stock requests</span><strong><?= (int) $alerts ?></strong></a>
    </div>
  </div>
</div>

<div class="two-col">
  <div class="panel">
    <div class="panel-h"><h3>Recent orders</h3><a href="<?= site_url('admin/orders') ?>" class="link-arrow">All orders <?= icon('arrow-right', 13) ?></a></div>
    <div class="table-wrap" style="border:0;border-radius:0">
      <table class="table">
        <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Payment</th><th class="text-right">Total</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $o): ?>
          <tr><td><a href="<?= site_url('admin/orders/' . $o['id']) ?>"><strong><?= esc($o['order_number']) ?></strong></a><div class="xs muted"><?= time_ago($o['created_at']) ?></div></td>
          <td><?= esc(trim($o['first_name'] . ' ' . $o['last_name'])) ?><div class="xs muted"><?= esc($o['company'] ?: $o['email']) ?></div></td>
          <td><?= status_badge($o['status']) ?></td><td><?= status_badge($o['payment_status']) ?></td><td class="text-right"><strong><?= money($o['grand_total']) ?></strong></td></tr>
        <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
  <div>
    <div class="panel">
      <div class="panel-h"><h3>Top products · 30 days</h3></div>
      <div class="panel-b">
        <?php foreach ($top as $t): ?>
          <div class="hbar"><span class="nm" title="<?= esc($t['product_name'], 'attr') ?>"><?= esc($t['product_name']) ?></span><span class="tr"><span style="width:<?= round($t['revenue'] / $topMax * 100) ?>%"></span></span><span class="v"><?= money($t['revenue'], false) ?></span></div>
        <?php endforeach ?>
        <?php if (! $top): ?><div class="empty-sm">No sales yet.</div><?php endif ?>
      </div>
    </div>
    <div class="panel">
      <div class="panel-h"><h3>Low stock</h3><a href="<?= site_url('admin/inventory') ?>" class="link-arrow">Inventory <?= icon('arrow-right', 13) ?></a></div>
      <div class="panel-b">
        <?php foreach ($lowStock as $l): ?>
          <div class="flex between mb-1 small"><a href="<?= site_url('admin/products/' . $l['product_id'] . '/edit') ?>"><?= esc($l['name']) ?> <span class="muted"><?= esc($l['label']) ?></span></a><span class="badge <?= $l['stock_qty'] <= 0 ? 'badge-red' : 'badge-amber' ?>"><?= (int) $l['stock_qty'] ?> left</span></div>
        <?php endforeach ?>
        <?php if (! $lowStock): ?><div class="empty-sm"><?= icon('check-circle', 18) ?> All stock levels healthy.</div><?php endif ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
