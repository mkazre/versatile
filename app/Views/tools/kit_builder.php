<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-hero">
  <div class="container" style="position:relative;z-index:1">
    <?= view('partials/crumbs', ['items' => ['Facility kit builder' => null]]) ?>
    <div class="eyebrow"><?= icon('sparkles', 14) ?> Versatile kit builder</div>
    <h1>Your monthly cleaning kit, worked out for you.</h1>
    <p>Pick your facility type and how many people use the site each day. We'll recommend the right products, sizes and quantities for a month — editable before you order.</p>
  </div>
</section>
<div class="container section">
  <form method="get" action="<?= site_url('kit-builder') ?>" class="card mb-4">
    <h3>1. What kind of facility?</h3>
    <div class="facility-grid mb-3">
      <?php foreach ($facilities as $key => $f): ?>
        <label class="facility"><input type="radio" name="facility" value="<?= $key ?>" <?= $facility === $key ? 'checked' : '' ?> required><span><?= icon($f['icon'], 26) ?><strong><?= esc($f['name']) ?></strong><small><?= esc($f['blurb']) ?></small></span></label>
      <?php endforeach ?>
    </div>
    <h3>2. How many people on site per day?</h3>
    <div class="flex flex-wrap" style="gap:18px">
      <input type="range" min="5" max="500" step="5" value="<?= (int) $people ?>" style="flex:1;min-width:220px;accent-color:var(--brand)" oninput="document.getElementById('kb-people').value=this.value">
      <input id="kb-people" class="input" type="number" name="people" min="1" max="5000" value="<?= (int) $people ?>" style="width:110px" aria-label="People per day" oninput="this.previousElementSibling.value=this.value">
      <span class="muted small">staff + visitors</span>
      <button class="btn btn-primary btn-lg" type="submit"><?= icon('sparkles', 17) ?> Build my kit</button>
    </div>
  </form>

  <?php if ($lines): ?>
    <div class="card">
      <div class="flex between flex-wrap mb-2">
        <div><h3 class="mb-0">Recommended monthly kit — <?= esc($facilities[$facility]['name']) ?></h3><div class="small muted">For about <?= (int) $people ?> people per day. Quantities are a planning guide; adjust in your cart.</div></div>
        <span class="price" style="font-size:26px"><?= money($total) ?></span>
      </div>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Product</th><th>Size</th><th class="text-right">Qty</th><th class="text-right">Unit</th><th class="text-right">Total</th></tr></thead>
          <tbody>
          <?php foreach ($lines as $l): ?>
            <tr><td><div class="cart-prod"><?= product_img($l['product']['image_path'], $l['product']['name']) ?><div><a class="nm" href="<?= $l['product']['url'] ?>"><?= esc($l['product']['name']) ?></a><div class="vr"><?= esc($l['product']['short_description']) ?></div></div></div></td>
            <td><?= esc($l['label']) ?></td><td class="text-right"><?= $l['qty'] ?></td><td class="text-right nowrap"><?= money($l['unit_price']) ?></td><td class="text-right nowrap"><strong><?= money($l['line_total']) ?></strong></td></tr>
          <?php endforeach ?>
          </tbody>
        </table>
      </div>
      <div class="flex between flex-wrap mt-3">
        <p class="small muted mb-0"><?= icon('percent', 14) ?> Volume discounts are applied automatically in the cart where quantities qualify.</p>
        <div class="flex flex-wrap">
          <a class="btn btn-outline" href="<?= site_url('contact?topic=' . urlencode('Dosing plan')) ?>">Get a tailored dosing plan</a>
          <form action="<?= site_url('kit-builder/add') ?>" method="post">
            <?= csrf_field() ?><input type="hidden" name="facility" value="<?= esc($facility, 'attr') ?>"><input type="hidden" name="people" value="<?= (int) $people ?>">
            <button class="btn btn-primary btn-lg" type="submit"><?= icon('cart', 18) ?> Add whole kit to cart</button>
          </form>
        </div>
      </div>
    </div>
  <?php endif ?>
</div>
<style>.table .cart-prod img{width:52px;height:52px}</style>
<?= $this->endSection() ?>
