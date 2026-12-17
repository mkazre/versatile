<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-hero">
  <div class="container-sm" style="position:relative;z-index:1">
    <?= view('partials/crumbs', ['items' => ['About' => null]]) ?>
    <div class="eyebrow">About us</div>
    <h1 style="font-size:clamp(28px,4vw,40px)">Supplying South African businesses with cleaning chemicals that hold up to daily use.</h1>
  </div>
</section>
<div class="container-sm section">
  <div class="prose">
    <p class="lead">Versatile Products supplies cleaning, hygiene and dosing chemicals to businesses across South Africa — from single-site offices to multi-branch retail and hospitality groups. The range runs from everyday surface cleaners to industrial degreasers and dilution control systems, all stocked and dispatched from our own warehouse.</p>
    <p>We work directly with facilities managers and procurement teams to standardise what a site uses, cut waste through concentrate and dosing systems, and keep reordering simple.</p>
  </div>
  <div class="kpis mt-4" style="grid-template-columns:repeat(4,1fr)">
    <div class="kpi"><div class="n"><?= esc(setting('stat_years', '15+')) ?></div><div class="l">Years supplying SA businesses</div></div>
    <div class="kpi"><div class="n"><?= esc(setting('stat_accounts', '500+')) ?></div><div class="l">Active business accounts</div></div>
    <div class="kpi"><div class="n"><?= esc(setting('stat_provinces', '9')) ?></div><div class="l">Provinces delivered to</div></div>
    <div class="kpi"><div class="n"><?= (int) $product_count ?></div><div class="l">Product ranges stocked</div></div>
  </div>
  <div class="grid grid-3 mt-4">
    <div class="card"><div class="ic" style="color:var(--accent-600)"><?= icon('flask', 26) ?></div><h3 class="mt-1">Quality sourcing</h3><p class="muted mb-0">Formulations chosen for performance in real commercial settings, not just lab results.</p></div>
    <div class="card"><div class="ic" style="color:var(--accent-600)"><?= icon('droplet', 26) ?></div><h3 class="mt-1">Dosing &amp; technical support</h3><p class="muted mb-0">Help getting dilution ratios, compatibility and dispensing equipment right for your site.</p></div>
    <div class="card"><div class="ic" style="color:var(--accent-600)"><?= icon('truck', 26) ?></div><h3 class="mt-1">Nationwide delivery</h3><p class="muted mb-0">Stocked and dispatched from our own warehouse to all nine provinces.</p></div>
  </div>
  <div class="cta-band mt-4">
    <h2>Want to standardise what your sites use?</h2>
    <p>We'll audit your current chemical spend and recommend a leaner range.</p>
    <div class="flex"><a href="<?= site_url('contact') ?>" class="btn btn-accent btn-lg">Get in touch</a></div>
  </div>
</div>
<?= $this->endSection() ?>
