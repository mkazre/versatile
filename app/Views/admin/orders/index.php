<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php $qs = $g ? '?' . http_build_query($g) : ''; ?>
<div class="panel">
  <div class="panel-h">
    <div class="tabs-mini">
      <a class="<?= empty($g['status']) ? 'on' : '' ?>" href="<?= site_url('admin/orders') ?>">All<span class="c"><?= array_sum($counts) ?></span></a>
      <?php foreach (order_statuses() as $k => $l): if (empty($counts[$k])) continue; ?>
        <a class="<?= ($g['status'] ?? '') === $k ? 'on' : '' ?>" href="?status=<?= $k ?>"><?= $l ?><span class="c"><?= (int) $counts[$k] ?></span></a>
      <?php endforeach ?>
    </div>
    <a class="btn btn-soft btn-sm" href="<?= site_url('admin/orders/export') . $qs ?>"><?= icon('download', 14) ?> Export CSV</a>
  </div>
  <form class="panel-b filters-bar" method="get" style="border-bottom:1px solid var(--border)">
    <?php if (! empty($g['status'])): ?><input type="hidden" name="status" value="<?= esc($g['status'], 'attr') ?>"><?php endif ?>
    <input class="input" name="q" value="<?= esc($g['q'] ?? '', 'attr') ?>" placeholder="Order #, name, email, company, PO…" style="min-width:260px">
    <select class="select" name="payment"><option value="">Any payment status</option><?php foreach (['paid', 'unpaid', 'failed', 'refunded'] as $p): ?><option <?= ($g['payment'] ?? '') === $p ? 'selected' : '' ?>><?= $p ?></option><?php endforeach ?></select>
    <select class="select" name="method"><option value="">Any method</option><?php foreach (payment_methods() as $k => $l): ?><option value="<?= $k ?>" <?= ($g['method'] ?? '') === $k ? 'selected' : '' ?>><?= esc($l) ?></option><?php endforeach ?></select>
    <input class="input" type="date" name="from" value="<?= esc($g['from'] ?? '', 'attr') ?>" aria-label="From date">
    <input class="input" type="date" name="to" value="<?= esc($g['to'] ?? '', 'attr') ?>" aria-label="To date">
    <button class="btn btn-primary btn-sm" type="submit">Filter</button>
    <a class="btn btn-ghost btn-sm" href="<?= site_url('admin/orders') ?>">Reset</a>
  </form>
  <div class="table-wrap" style="border:0;border-radius:0">
    <table class="table">
      <thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Delivery</th><th>Payment</th><th>Status</th><th class="text-right">Total</th></tr></thead>
      <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><a href="<?= site_url('admin/orders/' . $o['id']) ?>"><strong><?= esc($o['order_number']) ?></strong></a><?= $o['po_number'] ? '<div class="xs muted">PO ' . esc($o['po_number']) . '</div>' : '' ?></td>
          <td class="nowrap"><?= fmt_date($o['created_at'], 'j M Y') ?><div class="xs muted"><?= fmt_date($o['created_at'], 'H:i') ?></div></td>
          <td><?= esc(trim($o['first_name'] . ' ' . $o['last_name'])) ?><div class="xs muted"><?= esc($o['company'] ?: $o['email']) ?></div></td>
          <td class="small"><?= $o['delivery_method'] === 'collect' ? 'Collect' : esc($o['ship_province']) ?></td>
          <td><?= status_badge($o['payment_status']) ?><div class="xs muted"><?= esc($o['payment_method']) ?></div></td>
          <td><?= status_badge($o['status']) ?></td>
          <td class="text-right nowrap"><strong><?= money($o['grand_total']) ?></strong></td>
        </tr>
      <?php endforeach ?>
      <?php if (! $orders): ?><tr><td colspan="7" class="empty-sm">No orders match these filters.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
  <div class="panel-b pagination"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>
