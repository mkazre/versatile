<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$why = [
    ['zap', 'Same-day dispatch', 'In-stock orders placed before 1pm ship the same day.'],
    ['truck', 'Free metro delivery', 'Free delivery on orders over R2,500 in the Gauteng metro.'],
    ['file', 'SDS on every product', 'Safety Data Sheets available for the full range, on request.'],
    ['shield', 'Compliance-aligned formulas', 'Formulations aligned to relevant local safety standards where applicable.'],
    ['droplet', 'Dilution control systems', 'Dosing stations that cut chemical waste and lower cost-per-litre.'],
    ['percent', 'Tiered volume pricing', 'Automatic discounts when you order 6, 12 or 24+ units of a line.'],
    ['user', 'Dedicated account managers', 'A named contact for business and multi-site accounts.'],
    ['clock', 'Long shelf life', 'Formulations tested to remain stable for 24 months unopened.'],
    ['tag', 'Private-label packaging', 'Custom labelling available for qualifying order volumes.'],
    ['phone', 'Technical dosing support', 'A support line for dosing ratios and chemical compatibility questions.'],
    ['credit-card', 'Consolidated invoicing', 'One monthly invoice for account holders instead of per-order billing.'],
    ['map-pin', 'Nationwide courier network', 'Delivery coverage across all nine provinces.'],
    ['repeat', 'Returns guarantee', 'Damaged or incorrect stock replaced without hassle.'],
    ['flask', 'Concentrate ranges', 'Concentrated lines reduce freight volume and storage footprint.'],
    ['grid', 'Colour-coded systems', 'Colour-coded bottles and labels for HACCP-style site zoning.'],
    ['check-circle', 'Certificates of Analysis', 'A COA available on request for any product batch.'],
    ['utensils', 'Food-grade options', 'Low-foam, rinse-free formulations for food-handling environments.'],
    ['users', 'Equipment training included', 'Dosing guides and basic training provided with equipment orders.'],
    ['sparkles', 'Reduced-impact range', 'An eco-concentrate line with reduced-phosphate formulas.'],
    ['list', 'Saved reorder lists', 'Account holders can reorder their usual basket in one click.'],
];
?>
<section class="hero">
  <div class="container hero-grid">
    <div>
      <div class="eyebrow"><?= icon('shield', 14) ?> Enterprise cleaning supply</div>
      <h1>Commercial-grade cleaning chemicals, delivered where you need them.</h1>
      <p class="lead">From everyday surface cleaners to industrial degreasers and dosing systems — stocked, dispatched and backed by a team that understands dilution, compliance and reorder cycles.</p>
      <div class="hero-ctas">
        <a href="<?= site_url('shop') ?>" class="btn btn-primary btn-lg">Shop the range <?= icon('arrow-right', 18) ?></a>
        <a href="<?= site_url('quote') ?>" class="btn btn-outline btn-lg">Request a quote</a>
      </div>
      <div class="stats">
        <div><div class="stat-n"><?= esc(setting('stat_years', '15+')) ?></div><div class="stat-l">Years supplying SA businesses</div></div>
        <div><div class="stat-n"><?= esc(setting('stat_accounts', '500+')) ?></div><div class="stat-l">Active business accounts</div></div>
        <div><div class="stat-n"><?= esc(setting('stat_provinces', '9')) ?></div><div class="stat-l">Provinces delivered to</div></div>
      </div>
    </div>
    <div class="hero-visual" aria-hidden="true">
      <div class="hero-card main"><img src="<?= base_url('assets/img/logo.png') ?>" alt=""></div>
      <div class="hero-card float f1"><span class="ic"><?= icon('truck', 20) ?></span><div><strong>Same-day dispatch</strong><span class="muted xs">Order before 1pm</span></div></div>
      <div class="hero-card float f2"><span class="ic"><?= icon('droplet', 20) ?></span><div><strong>Know your cost per litre</strong><span class="muted xs">with our dilution calculator</span></div></div>
    </div>
  </div>
</section>

<div class="trust-strip">
  <div class="container">
    <div class="trust-item"><?= icon('truck', 26) ?><div><strong>Nationwide delivery</strong><span>All 9 provinces · free over R2,500 in Gauteng</span></div></div>
    <div class="trust-item"><?= icon('lock', 26) ?><div><strong>Secure checkout</strong><span>Card, Instant EFT or 30-day account</span></div></div>
    <div class="trust-item"><?= icon('percent', 26) ?><div><strong>Volume pricing</strong><span>Up to 12% off automatically</span></div></div>
    <div class="trust-item"><?= icon('file', 26) ?><div><strong>SDS library</strong><span>Safety data for every product</span></div></div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="sec-head"><div><h2>Shop by category</h2><p>Everything a facility team needs, organised the way you clean.</p></div><a href="<?= site_url('shop') ?>" class="link-arrow">All products <?= icon('arrow-right', 14) ?></a></div>
    <div class="cat-grid">
      <?php foreach ($categories as $c): ?>
        <a href="<?= site_url('shop/category/' . $c['slug']) ?>" class="cat-card">
          <span class="ic"><?= icon($c['icon'] ?: 'box', 22) ?></span>
          <strong><?= esc($c['name']) ?></strong>
          <span class="muted small"><?= (int) $c['product_count'] ?> product<?= (int) $c['product_count'] === 1 ? '' : 's' ?></span>
          <span class="go">Shop now &rarr;</span>
        </a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="sec-head"><div><h2>Popular with our customers</h2><p>The lines facilities managers reorder most.</p></div><a href="<?= site_url('shop') ?>" class="link-arrow">View full catalogue <?= icon('arrow-right', 14) ?></a></div>
    <div class="product-grid">
      <?php foreach ($featured as $p): ?><?= view('partials/product_card', ['p' => $p]) ?><?php endforeach ?>
    </div>
  </div>
</section>

<section class="section section-surface">
  <div class="container">
    <div class="sec-head"><div><div class="eyebrow"><?= icon('sparkles', 14) ?> Built for procurement teams</div><h2>Tools that make bulk ordering effortless</h2></div></div>
    <div class="tools-grid">
      <a class="tool-card" href="<?= site_url('build-a-bundle') ?>" style="border-color:var(--accent)"><span class="ic"><?= icon('box', 22) ?></span><h3>Build your own bundle <span class="nav-new">NEW</span></h3><p>Mix any products and sizes into one package — the more variety, the bigger the discount.</p><span class="link-arrow">Start building <?= icon('arrow-right', 14) ?></span></a>
      <a class="tool-card" href="<?= site_url('kit-builder') ?>"><span class="ic"><?= icon('sparkles', 22) ?></span><h3>Facility kit builder</h3><p>Tell us your facility type and headcount — get a ready-to-order monthly kit.</p><span class="link-arrow">Build a kit <?= icon('arrow-right', 14) ?></span></a>
      <a class="tool-card" href="<?= site_url('quick-order') ?>"><span class="ic"><?= icon('list', 22) ?></span><h3>Bulk order pad</h3><p>Every product and size on one screen with live bulk pricing. Type quantities, add it all in one click.</p><span class="link-arrow">Open order pad <?= icon('arrow-right', 14) ?></span></a>
      <a class="tool-card" href="<?= site_url('tools/dilution-calculator') ?>"><span class="ic"><?= icon('calculator', 22) ?></span><h3>Dilution calculator</h3><p>See exactly how many litres of solution a concentrate makes — and the true cost per litre.</p><span class="link-arrow">Calculate <?= icon('arrow-right', 14) ?></span></a>
    </div>
  </div>
</section>

<section class="section section-tint">
  <div class="container">
    <div class="sec-head"><div><h2>Why businesses choose us</h2><p>Twenty reasons facilities and procurement teams standardise on Versatile Products.</p></div></div>
    <div class="feat-grid">
      <?php foreach ($why as [$ic, $t, $d]): ?>
        <div class="feat"><div class="ic"><?= icon($ic, 22) ?></div><strong><?= esc($t) ?></strong><span><?= esc($d) ?></span></div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<?php if ($reviews): ?>
<section class="section">
  <div class="container">
    <div class="sec-head"><div><h2>Trusted on site, every day</h2><p>Verified reviews from business customers.</p></div></div>
    <div class="testimonials">
      <?php foreach ($reviews as $r): ?>
        <div class="quote-card">
          <?= stars((float) $r['rating'], 16) ?>
          <strong style="color:var(--ink)"><?= esc($r['title']) ?></strong>
          <p>“<?= esc($r['body']) ?>”</p>
          <div class="who"><strong><?= esc($r['name']) ?></strong> on <a href="<?= site_url('product/' . $r['slug']) ?>"><?= esc($r['product_name']) ?></a><?php if ($r['is_verified']): ?> · <span class="verified"><?= icon('check-circle', 13) ?> Verified buyer</span><?php endif ?></div>
        </div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php if ($recent): ?>
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="sec-head"><div><h2>Recently viewed</h2></div></div>
    <div class="product-grid"><?php foreach ($recent as $p): ?><?= view('partials/product_card', ['p' => $p]) ?><?php endforeach ?></div>
  </div>
</section>
<?php endif ?>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="cta-band">
      <h2>Need a dosing plan for your site?</h2>
      <p>Tell us about your facility and we'll put together a product and dosing recommendation.</p>
      <div class="flex flex-wrap">
        <a href="<?= site_url('contact?topic=' . urlencode('Dosing plan')) ?>" class="btn btn-accent btn-lg">Talk to our team</a>
        <a href="<?= site_url('account/register') ?>" class="btn btn-white btn-lg">Open a business account</a>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
