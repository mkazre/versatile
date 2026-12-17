<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container text-center" style="padding:72px var(--gutter)">
  <div class="empty" style="padding:0">
    <div class="ic"><?= icon('search', 30) ?></div>
    <h1 style="font-size:34px">We couldn't find that page</h1>
    <p class="lead">It may have moved, or the link may be out of date. Try searching, or start from one of these.</p>
    <form action="<?= site_url('shop') ?>" method="get" class="input-group" style="max-width:460px;margin:0 auto 24px">
      <input class="input" name="q" placeholder="Search products…" aria-label="Search products"><button class="btn btn-primary">Search</button>
    </form>
  </div>
  <div class="product-grid mt-4" style="text-align:left"><?php foreach ($featured as $p): ?><?= view('partials/product_card', ['p' => $p]) ?><?php endforeach ?></div>
</div>
<?= $this->endSection() ?>
