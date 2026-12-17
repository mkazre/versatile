<?php /** Slide-out mini cart. @var array $sum */ ?>
<div class="drawer-body">
  <?php if (! $sum['lines']): ?>
    <div class="empty" style="padding:48px 0">
      <div class="ic"><?= icon('cart', 26) ?></div>
      <h3>Your cart is empty</h3>
      <a href="<?= site_url('shop') ?>" class="btn btn-primary mt-2">Start shopping</a>
    </div>
  <?php else: ?>
    <?= view('cart/_meter', ['sum' => $sum]) ?>
    <?php foreach ($sum['lines'] as $l): ?>
      <div class="mini-line">
        <?= product_img($l['image'], $l['name']) ?>
        <div style="flex:1;min-width:0">
          <a class="nm" href="<?= site_url('product/' . $l['slug']) ?>"><?= esc($l['name']) ?></a>
          <div class="vr"><?= esc($l['variant_label']) ?> · Qty <?= $l['qty'] ?></div>
          <?php if ($l['tier_percent'] > 0): ?><span class="tier-tag"><?= (float) $l['tier_percent'] ?>% off</span><?php endif ?>
        </div>
        <strong style="color:var(--brand);white-space:nowrap"><?= money($l['line_total']) ?></strong>
      </div>
    <?php endforeach ?>
  <?php endif ?>
</div>
<?php if ($sum['lines']): ?>
  <div class="drawer-foot">
    <div class="sum-row"><span>Subtotal</span><strong><?= money($sum['items_total']) ?></strong></div>
    <?php if ($sum['volume_discount'] > 0): ?><div class="sum-row discount small"><span>Volume savings included</span><span>−<?= money($sum['volume_discount']) ?></span></div><?php endif ?>
    <div class="grid grid-2" style="gap:10px;margin-top:12px">
      <a href="<?= site_url('cart') ?>" class="btn btn-outline">View cart</a>
      <a href="<?= site_url('checkout') ?>" class="btn btn-primary">Checkout</a>
    </div>
  </div>
<?php endif ?>
