<?php /** @var array $sum */ ?>
<div class="sum-row"><span>Subtotal (<?= $sum['count'] ?> item<?= $sum['count'] === 1 ? '' : 's' ?>)</span><span><?= money($sum['subtotal']) ?></span></div>
<?php if ($sum['bulk_discount'] > 0): ?><div class="sum-row discount"><span>Bulk discount</span><span>−<?= money($sum['bulk_discount']) ?></span></div><?php endif ?>
<?php if ($sum['bundle_discount'] > 0): ?><div class="sum-row discount"><span>Bundle discount</span><span>−<?= money($sum['bundle_discount']) ?></span></div><?php endif ?>
<?php if ($sum['coupon_discount'] > 0): ?><div class="sum-row discount"><span>Promo <?= esc($sum['coupon']['code']) ?></span><span>−<?= money($sum['coupon_discount']) ?></span></div><?php endif ?>
<div class="sum-row">
  <span><?= esc($sum['shipping']['label']) ?></span>
  <span><?= ! $sum['shipping']['known'] ? '<span class="muted">—</span>' : ($sum['shipping']['cost'] > 0 ? money($sum['shipping']['cost']) : '<strong style="color:var(--ok)">FREE</strong>') ?></span>
</div>
<?php if (! $sum['prices_incl_vat']): ?><div class="sum-row"><span>VAT (<?= (float) $sum['vat_rate'] ?>%)</span><span><?= money($sum['vat']) ?></span></div><?php endif ?>
<div class="sum-row total"><span>Total</span><span><?= money($sum['total']) ?></span></div>
<?php if ($sum['prices_incl_vat']): ?><div class="sum-note">Includes <?= money($sum['vat']) ?> VAT (<?= (float) $sum['vat_rate'] ?>%)</div><?php endif ?>
