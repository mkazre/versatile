<?php /** Free-delivery progress meter. @var array $sum */
if ($sum['delivery_method'] === 'collect' || ! $sum['free_ship_threshold']) return; ?>
<div class="ship-meter">
  <?php if ($sum['shipping']['free'] && $sum['shipping']['known']): ?>
    <?= icon('check-circle', 16) ?> <strong>You've unlocked free delivery</strong><?= $sum['province'] ? ' to ' . esc($sum['province']) : '' ?>.
  <?php elseif ($sum['free_ship_remaining'] > 0): ?>
    <?= icon('truck', 16) ?> Add <strong><?= money($sum['free_ship_remaining']) ?></strong> more for <strong>free delivery</strong><?= $sum['province'] ? ' to ' . esc($sum['province']) : ' (Gauteng metro)' ?>.
  <?php else: ?>
    <?= icon('truck', 16) ?> Your order qualifies for free delivery in the Gauteng metro.
  <?php endif ?>
  <div class="bar"><span style="width:<?= (int) $sum['free_ship_progress'] ?>%"></span></div>
</div>
