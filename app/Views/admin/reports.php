<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php $max = max(1, max($daily ?: [0])); $orders = (int) $totals['orders'];
$hb = static function (array $rows, string $label, string $val = 'revenue') { $m = max(1, ...array_map(static fn ($r) => (float) $r[$val], $rows ?: [[$val => 1]]));
  $o = ''; foreach ($rows as $r) { $o .= '<div class="hbar"><span class="nm" title="' . esc($r[$label], 'attr') . '">' . esc($r[$label] ?: '—') . '</span><span class="tr"><span style="width:' . round($r[$val] / $m * 100) . '%"></span></span><span class="v">' . money($r[$val], false) . '</span></div>'; }
  return $o ?: '<div class="empty-sm">No data in this period.</div>'; }; ?>
<form class="panel panel-b filters-bar" method="get">
  <label class="small muted">From</label><input class="input" type="date" name="from" value="<?= esc($from, 'attr') ?>">
  <label class="small muted">To</label><input class="input" type="date" name="to" value="<?= esc($to, 'attr') ?>">
  <button class="btn btn-primary btn-sm">Apply</button>
  <?php foreach (['7' => '7 days', '30' => '30 days', '90' => '90 days', '365' => '12 months'] as $d => $l): ?><a class="chip" href="?from=<?= date('Y-m-d', strtotime('-' . ($d - 1) . ' days')) ?>&to=<?= date('Y-m-d') ?>"><?= $l ?></a><?php endforeach ?>
  <a class="btn btn-soft btn-sm" style="margin-left:auto" href="<?= site_url('admin/orders/export?from=' . $from . '&to=' . $to) ?>"><?= icon('download', 14) ?> Export orders</a>
</form>
<div class="stat-grid">
  <div class="stat"><div class="l">Revenue (incl. VAT)</div><div class="n"><?= money($totals['revenue'], false) ?></div><div class="d muted">VAT <?= money($totals['vat'], false) ?></div></div>
  <div class="stat"><div class="l">Orders</div><div class="n"><?= $orders ?></div><div class="d muted">AOV <?= money($orders ? $totals['revenue'] / $orders : 0, false) ?></div></div>
  <div class="stat"><div class="l">Bulk &amp; bundle discounts given</div><div class="n"><?= money($totals['bulk'], false) ?></div><div class="d muted">Coupons <?= money($totals['coupons'], false) ?></div></div>
  <div class="stat"><div class="l">Bundle sales</div><div class="n"><?= money($bundles['revenue'] ?? 0, false) ?></div><div class="d muted"><?= (int) ($bundles['orders'] ?? 0) ?> orders with a bundle</div></div>
</div>
<div class="panel"><div class="panel-h"><h3>Daily revenue</h3></div><div class="panel-b">
  <div class="bar-chart"><?php foreach ($daily as $d => $v): ?><div class="b" style="height:<?= max(1, round($v / $max * 100)) ?>%"><span><?= date('j M', strtotime($d)) ?>: <?= money($v, false) ?></span></div><?php endforeach ?></div>
  <div class="chart-x"><span><?= fmt_date($from) ?></span><span><?= fmt_date($to) ?></span></div>
</div></div>
<div class="two-col-even">
  <div class="panel"><div class="panel-h"><h3>Top products &amp; sizes</h3></div>
    <table class="table"><thead><tr><th>Product</th><th class="text-right">Units</th><th class="text-right">Revenue</th></tr></thead><tbody>
    <?php foreach ($products as $p): ?><tr><td><?= esc($p['product_name']) ?> <span class="muted small"><?= esc($p['variant_label']) ?></span></td><td class="text-right"><?= (int) $p['units'] ?></td><td class="text-right"><?= money($p['revenue'], false) ?></td></tr><?php endforeach ?>
    <?php if (! $products): ?><tr><td colspan="3" class="empty-sm">No sales.</td></tr><?php endif ?>
    </tbody></table></div>
  <div>
    <div class="panel"><div class="panel-h"><h3>By category</h3></div><div class="panel-b"><?= $hb($categories, 'name') ?></div></div>
    <div class="panel"><div class="panel-h"><h3>By province</h3></div><div class="panel-b"><?= $hb($provinces, 'province') ?></div></div>
  </div>
</div>
<div class="two-col-even">
  <div class="panel"><div class="panel-h"><h3>Payment methods</h3></div><table class="table"><tbody>
    <?php foreach ($methods as $m): ?><tr><td><?= esc(payment_methods()[$m['payment_method']] ?? $m['payment_method']) ?></td><td class="text-right"><?= (int) $m['n'] ?> orders</td><td class="text-right"><?= money($m['revenue'], false) ?></td></tr><?php endforeach ?>
  </tbody></table></div>
  <div class="panel"><div class="panel-h"><h3>Top customers</h3></div><table class="table"><tbody>
    <?php foreach ($customers as $c): ?><tr><td><?= esc($c['company'] ?: $c['name']) ?><div class="xs muted"><?= esc($c['email']) ?></div></td><td class="text-right"><?= (int) $c['n'] ?></td><td class="text-right"><?= money($c['revenue'], false) ?></td></tr><?php endforeach ?>
  </tbody></table></div>
</div>
<?= $this->endSection() ?>
