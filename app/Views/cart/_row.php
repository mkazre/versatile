<?php /** One cart line. @var array $l */ ?>
<tr>
  <td class="c-prod">
    <div class="cart-prod">
      <a href="<?= site_url('product/' . $l['slug']) ?>"><?= product_img($l['image'], $l['name']) ?></a>
      <div>
        <a href="<?= site_url('product/' . $l['slug']) ?>" class="nm"><?= esc($l['name']) ?></a>
        <div class="vr"><?= esc($l['variant_label']) ?><?= $l['sku'] ? ' · ' . esc($l['sku']) : '' ?></div>
        <?php if ($l['bulk_percent'] > 0): ?><span class="tier-tag"><?= (float) $l['bulk_percent'] ?>% bulk discount</span><?php endif ?>
        <?php if ($l['next_tier']): ?>
          <button type="button" class="nudge" data-set-qty="<?= esc($l['key'], 'attr') ?>" data-qty-to="<?= (int) $l['next_tier']['target_qty'] ?>"><?= icon('zap', 12) ?> Add <?= (int) $l['next_tier']['need'] ?> more → <?= (float) $l['next_tier']['percent'] ?>% off</button>
        <?php endif ?>
        <?php if ($l['stock_issue']): ?><div class="stock-out mt-1"><?= esc($l['stock_issue']) ?></div><?php endif ?>
      </div>
    </div>
  </td>
  <td class="c-price nowrap"><?= money($l['unit_price']) ?></td>
  <td>
    <div class="qty sm">
      <button type="button" data-qty="down" aria-label="Decrease"><?= icon('minus', 14) ?></button>
      <input type="number" min="0" step="<?= (int) $l['qty_step'] ?>" max="<?= $l['stock'] !== null && ! setting('allow_backorders', 0) ? max(0, $l['stock']) : 9999 ?>" value="<?= $l['qty'] ?>" data-line="<?= esc($l['key'], 'attr') ?>" aria-label="Quantity for <?= esc($l['name'], 'attr') ?>">
      <button type="button" data-qty="up" aria-label="Increase"><?= icon('plus', 14) ?></button>
    </div>
  </td>
  <td class="text-right nowrap">
    <strong style="color:var(--brand)"><?= money($l['line_total']) ?></strong>
    <?php if ($l['line_discount'] > 0): ?><div class="xs muted" style="text-decoration:line-through"><?= money($l['line_gross']) ?></div><?php endif ?>
  </td>
  <td class="text-right"><button class="rm-btn" data-remove="<?= esc($l['key'], 'attr') ?>" aria-label="Remove <?= esc($l['name'], 'attr') ?>"><?= icon('trash', 18) ?></button></td>
</tr>
