<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container" style="padding-bottom:72px">
  <div class="page-head" style="padding-bottom:12px">
    <?= view('partials/crumbs', ['items' => ['Cart' => null]]) ?>
    <h1>Your cart</h1>
  </div>
  <div id="cart-body"><?= view('cart/_body', ['sum' => $sum]) ?></div>
</div>
<?= $this->endSection() ?>
