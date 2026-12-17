<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container account-layout">
  <?= view('account/_nav') ?>
  <div>
    <div class="flex between flex-wrap mb-2">
      <a href="<?= site_url('account/orders') ?>" class="link-arrow"><?= icon('chevron-left', 14) ?> All orders</a>
      <div class="flex">
        <a class="btn btn-soft btn-sm" target="_blank" href="<?= site_url('order/' . $order['order_number'] . '/invoice') ?>"><?= icon('printer', 15) ?> Tax invoice</a>
        <form action="<?= site_url('account/orders/' . $order['order_number'] . '/reorder') ?>" method="post"><?= csrf_field() ?><button class="btn btn-primary btn-sm" type="submit"><?= icon('repeat', 15) ?> Reorder</button></form>
      </div>
    </div>
    <?= view('partials/order_tracking', ['order' => $order, 'items' => $items, 'history' => $history]) ?>
    <?php if ($order['payment_method'] === 'eft' && $order['payment_status'] !== 'paid'): ?>
      <div class="card mt-3"><h3>EFT payment details</h3><p>Reference: <strong><?= esc($order['order_number']) ?></strong> · Amount: <strong><?= money($order['grand_total']) ?></strong></p><div class="bank-box"><?= esc(setting('bank_details')) ?></div></div>
    <?php elseif ($order['payment_method'] === 'payfast' && $order['payment_status'] !== 'paid' && ! in_array($order['status'], ['cancelled', 'refunded'], true)): ?>
      <a class="btn btn-accent mt-3" href="<?= site_url('checkout/pay/' . $order['order_number']) ?>"><?= icon('credit-card', 16) ?> Complete payment</a>
    <?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
