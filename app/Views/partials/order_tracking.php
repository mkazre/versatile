<?php
/** Order progress tracker + timeline (public tracking & account). */
$steps   = $order['delivery_method'] === 'collect'
    ? ['pending' => 'Order placed', 'processing' => 'Preparing', 'ready' => 'Ready to collect', 'completed' => 'Collected']
    : ['pending' => 'Order placed', 'processing' => 'Preparing', 'shipped' => 'On its way', 'delivered' => 'Delivered'];
$rank    = ['pending' => 0, 'awaiting_payment' => 0, 'on_hold' => 0, 'processing' => 1, 'ready' => 2, 'shipped' => 2, 'delivered' => 3, 'completed' => 3];
$current = $rank[$order['status']] ?? 0;
$halted  = in_array($order['status'], ['cancelled', 'refunded'], true);
?>
<div class="card">
  <div class="flex between flex-wrap">
    <div><div class="small muted">Order</div><h3 class="mb-0"><?= esc($order['order_number']) ?></h3><div class="small muted">Placed <?= fmt_date($order['created_at'], 'j M Y, H:i') ?></div></div>
    <div class="flex"><?= status_badge($order['status']) ?> <?= status_badge($order['payment_status']) ?></div>
  </div>
  <?php if ($halted): ?>
    <div class="alert alert-error mt-2"><?= icon('alert', 18) ?><div>This order was <?= esc(strtolower(order_statuses()[$order['status']])) ?>. Contact us if you have questions.</div></div>
  <?php else: ?>
    <div class="progress-track">
      <?php $i = 0; foreach ($steps as $label): ?>
        <div class="st <?= $i <= $current ? 'done' : '' ?>"><div class="c"><?= $i <= $current ? icon('check', 16) : '' ?></div><?= esc($label) ?></div>
      <?php $i++; endforeach ?>
    </div>
  <?php endif ?>
  <?php if ($order['tracking_number']): ?>
    <div class="alert alert-info"><?= icon('truck', 18) ?><div>Shipped with <strong><?= esc($order['courier'] ?: 'our courier') ?></strong> · Waybill <strong><?= esc($order['tracking_number']) ?></strong></div></div>
  <?php endif ?>
  <div class="grid grid-2 mt-2">
    <div>
      <h4>Items</h4>
      <?php foreach ($items as $it): ?><div class="co-line"><div class="nm"><?= esc($it['product_name']) ?><small><?= esc($it['variant_label']) ?> × <?= $it['qty'] ?></small></div><strong><?= money($it['line_total']) ?></strong></div><?php endforeach ?>
      <div class="sum-row total"><span>Total</span><span><?= money($order['grand_total']) ?></span></div>
    </div>
    <div>
      <h4>History</h4>
      <ul class="timeline">
        <?php foreach (array_reverse($history) as $h): if (! isset(order_statuses()[$h['status']]) && $h['status'] !== 'paid') continue; ?>
          <li class="done"><span class="dot"></span><strong><?= esc(order_statuses()[$h['status']] ?? ucfirst($h['status'])) ?></strong><span><?= fmt_date($h['created_at'], 'j M Y, H:i') ?></span><?php if ($h['note'] && ($h['is_customer_note'] || in_array($h['status'], ['pending', 'paid'], true))): ?><div class="small" style="color:var(--ink-2)"><?= esc($h['note']) ?></div><?php endif ?></li>
        <?php endforeach ?>
      </ul>
    </div>
  </div>
</div>
