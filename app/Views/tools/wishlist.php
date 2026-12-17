<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container" style="padding-bottom:72px">
  <div class="page-head">
    <?= view('partials/crumbs', ['items' => ['Wishlist' => null]]) ?>
    <h1>Your wishlist</h1>
    <p><?= auth_user() ? 'Saved to your account across devices.' : 'Saved for this browser session. <a href="' . site_url('account/login?next=wishlist') . '">Sign in</a> to keep it.' ?></p>
  </div>
  <?php if (! $products): ?>
    <div class="empty"><div class="ic"><?= icon('heart', 28) ?></div><h3>No saved products</h3><p>Tap the heart on any product to save it for later.</p><a href="<?= site_url('shop') ?>" class="btn btn-primary">Browse products</a></div>
  <?php else: ?>
    <div class="product-grid"><?php foreach ($products as $p): ?><?= view('partials/product_card', ['p' => $p, 'wish' => array_map('intval', array_column($products, 'id'))]) ?><?php endforeach ?></div>
  <?php endif ?>
</div>
<?= $this->endSection() ?>
