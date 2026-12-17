<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-sm text-center" style="padding:72px 16px">
  <div class="empty" style="padding:0">
    <div class="ic" style="background:var(--warn-50);color:var(--warn)"><?= icon('alert', 30) ?></div>
    <h1 style="font-size:30px">Payment not completed</h1>
    <p class="lead">Your order <strong><?= esc($order['order_number']) ?></strong> is saved, but the payment was cancelled. Nothing has been charged.</p>
    <div class="flex flex-wrap" style="justify-content:center">
      <a href="<?= site_url('checkout/pay/' . $order['order_number'] . '?t=' . $order['guest_token']) ?>" class="btn btn-primary btn-lg">Try payment again</a>
      <a href="<?= site_url('contact?topic=' . urlencode('Order support')) ?>" class="btn btn-outline btn-lg">Pay by EFT instead</a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
