<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-sm" style="padding-bottom:72px">
  <div class="page-head">
    <?= view('partials/crumbs', ['items' => ['Track order' => null]]) ?>
    <h1>Track your order</h1>
    <p>Enter your order number and the email address used at checkout.</p>
  </div>
  <form action="<?= site_url('track') ?>" method="post" class="card mb-3">
    <?= csrf_field() ?>
    <div class="form-row">
      <div class="field"><label for="t-num">Order number</label><input id="t-num" class="input" name="order_number" placeholder="VP-010001" value="<?= esc(old('order_number', $order['order_number'] ?? ''), 'attr') ?>" required></div>
      <div class="field"><label for="t-email">Email address</label><input id="t-email" class="input" type="email" name="email" value="<?= esc(old('email', $order['email'] ?? ''), 'attr') ?>" required></div>
    </div>
    <button class="btn btn-primary" type="submit"><?= icon('search', 16) ?> Track order</button>
  </form>
  <?php if (! empty($order)): ?>
    <?= view('partials/order_tracking', ['order' => $order, 'items' => $items, 'history' => $history]) ?>
    <div class="mt-2"><a class="btn btn-soft btn-sm" target="_blank" href="<?= site_url('order/' . $order['order_number'] . '/invoice?t=' . $order['guest_token']) ?>"><?= icon('printer', 15) ?> View tax invoice</a></div>
  <?php endif ?>
</div>
<?= $this->endSection() ?>
