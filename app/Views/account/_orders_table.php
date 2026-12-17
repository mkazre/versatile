<?php if (! $orders): ?>
  <div class="empty card"><div class="ic"><?= icon('package-check', 26) ?></div><h3>No orders yet</h3><a class="btn btn-primary" href="<?= site_url('shop') ?>">Start shopping</a></div>
<?php else: ?>
<div class="table-wrap">
  <table class="table">
    <thead><tr><th>Order</th><th>Date</th><th>Status</th><th>Payment</th><th class="text-right">Total</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
      <tr>
        <td><a href="<?= site_url('account/orders/' . $o['order_number']) ?>"><strong><?= esc($o['order_number']) ?></strong></a><?= $o['po_number'] ? '<div class="xs muted">PO ' . esc($o['po_number']) . '</div>' : '' ?></td>
        <td class="nowrap"><?= fmt_date($o['created_at']) ?></td>
        <td><?= status_badge($o['status']) ?></td>
        <td><?= status_badge($o['payment_status']) ?></td>
        <td class="text-right nowrap"><strong><?= money($o['grand_total']) ?></strong></td>
        <td class="text-right nowrap">
          <form action="<?= site_url('account/orders/' . $o['order_number'] . '/reorder') ?>" method="post" style="display:inline"><?= csrf_field() ?><button class="btn btn-soft btn-xs" type="submit" title="Add all items to cart"><?= icon('repeat', 13) ?> Reorder</button></form>
          <a class="btn btn-ghost btn-xs" href="<?= site_url('account/orders/' . $o['order_number']) ?>">View</a>
        </td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table>
</div>
<?php endif ?>
