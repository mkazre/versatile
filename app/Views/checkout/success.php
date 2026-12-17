<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-sm" style="padding-bottom:72px">
  <div class="success-hero">
    <div class="ic"><?= icon('check', 38) ?></div>
    <h1 style="font-size:34px">Thank you, <?= esc($order['first_name']) ?>!</h1>
    <p class="lead">Your order <strong><?= esc($order['order_number']) ?></strong> has been received. A confirmation has been sent to <strong><?= esc($order['email']) ?></strong>.</p>
  </div>

  <?php if ($order['payment_method'] === 'eft' && $order['payment_status'] !== 'paid'): ?>
    <div class="card mb-3">
      <h3><?= icon('building', 18) ?> Complete your EFT payment</h3>
      <p>Please pay <strong><?= money($order['grand_total']) ?></strong> using <strong><?= esc($order['order_number']) ?></strong> as your reference. We'll dispatch as soon as it reflects.</p>
      <div class="bank-box"><?= esc(setting('bank_details')) ?></div>
    </div>
  <?php elseif ($order['payment_method'] === 'payfast' && $order['payment_status'] !== 'paid'): ?>
    <div class="alert alert-info"><?= icon('clock', 18) ?><div>We're waiting for PayFast to confirm your payment — this normally takes a few seconds. You'll get an email as soon as it's confirmed. <a href="<?= site_url('checkout/pay/' . $order['order_number'] . '?t=' . $token) ?>">Retry payment</a></div></div>
  <?php elseif ($order['payment_method'] === 'account'): ?>
    <div class="alert alert-success"><?= icon('check-circle', 18) ?><div>Charged to your business account — your invoice is payable within 30 days.</div></div>
  <?php elseif ($order['payment_status'] === 'paid'): ?>
    <div class="alert alert-success"><?= icon('check-circle', 18) ?><div>Payment confirmed — we're preparing your order.</div></div>
  <?php endif ?>

  <div class="card">
    <div class="flex between flex-wrap mb-2">
      <h3 class="mb-0">Order summary</h3>
      <div class="flex">
        <a href="<?= site_url('order/' . $order['order_number'] . '/invoice?t=' . $token) ?>" target="_blank" class="btn btn-soft btn-sm"><?= icon('printer', 15) ?> Tax invoice</a>
        <a href="<?= site_url(auth_user() ? 'account/orders/' . $order['order_number'] : 'track') ?>" class="btn btn-outline btn-sm"><?= icon('truck', 15) ?> Track order</a>
      </div>
    </div>
    <?php foreach ($items as $it): ?>
      <div class="co-line"><div class="nm"><?= esc($it['product_name']) ?><small><?= esc($it['variant_label']) ?> × <?= $it['qty'] ?></small></div><strong><?= money($it['line_total']) ?></strong></div>
    <?php endforeach ?>
    <div class="mt-2" style="max-width:360px;margin-left:auto">
      <div class="sum-row"><span>Subtotal</span><span><?= money($order['subtotal']) ?></span></div>
      <?php if ($order['volume_discount'] > 0): ?><div class="sum-row discount"><span>Volume discount</span><span>−<?= money($order['volume_discount']) ?></span></div><?php endif ?>
      <?php if ($order['discount_total'] > 0): ?><div class="sum-row discount"><span>Promo <?= esc($order['coupon_code']) ?></span><span>−<?= money($order['discount_total']) ?></span></div><?php endif ?>
      <div class="sum-row"><span><?= $order['delivery_method'] === 'collect' ? 'Collection' : 'Delivery' ?></span><span><?= $order['shipping_total'] > 0 ? money($order['shipping_total']) : 'FREE' ?></span></div>
      <div class="sum-row total"><span>Total</span><span><?= money($order['grand_total']) ?></span></div>
      <div class="sum-note">Includes <?= money($order['vat_total']) ?> VAT</div>
    </div>
  </div>

  <?php if (! auth_user()): ?>
    <div class="card-tint mt-3 flex between flex-wrap">
      <div><strong style="color:var(--brand)">Save time next order</strong><div class="small muted">Create an account to reorder in one click, save lists and apply for 30-day terms.</div></div>
      <a href="<?= site_url('account/register') ?>" class="btn btn-primary">Create account</a>
    </div>
  <?php endif ?>
  <div class="text-center mt-4"><a href="<?= site_url('shop') ?>" class="btn btn-ghost">Continue shopping</a></div>
</div>
<?= $this->endSection() ?>
