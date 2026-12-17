<?php
/** Storefront master layout: promo bar, header, nav, drawers, footer. */
$cartCount = (new \App\Libraries\Cart())->count();
$wishCount = count((new \App\Libraries\Wishlist())->ids());
$cmpCount  = count(\App\Libraries\Browsing::compareIds());
$cats      = (new \App\Libraries\Catalog())->categories();
$user      = auth_user();
$seg       = service('uri')->getSegment(1);
?>
<!doctype html>
<html lang="en-ZA">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($meta_title ?? setting('store_name')) ?></title>
  <meta name="description" content="<?= esc($meta_description ?? setting('store_tagline'), 'attr') ?>">
  <meta name="base-url" content="<?= base_url() ?>">
  <meta name="csrf-name" content="<?= csrf_token() ?>">
  <meta name="csrf-hash" content="<?= csrf_hash() ?>">
  <meta name="theme-color" content="#1B4D3E">
  <link rel="canonical" href="<?= esc(current_url(), 'attr') ?>">
  <meta property="og:site_name" content="<?= esc(setting('store_name'), 'attr') ?>">
  <meta property="og:title" content="<?= esc($meta_title ?? setting('store_name'), 'attr') ?>">
  <meta property="og:description" content="<?= esc($meta_description ?? setting('store_tagline'), 'attr') ?>">
  <meta property="og:image" content="<?= esc($og_image ?? base_url('assets/img/logo.png'), 'attr') ?>">
  <meta property="og:type" content="<?= isset($p) ? 'product' : 'website' ?>">
  <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('assets/css/store.css') ?>">
  <?= $this->renderSection('head') ?>
  <script type="application/ld+json"><?= json_encode([
      '@context' => 'https://schema.org', '@type' => 'Organization', 'name' => setting('store_name'),
      'url' => base_url(), 'logo' => base_url('assets/img/logo.png'), 'email' => setting('store_email'), 'telephone' => setting('store_phone'),
  ], JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<?php if ($promo = setting('promo_bar')): ?>
  <div class="promo-bar"><?= esc($promo) ?></div>
<?php endif ?>

<header class="site-header">
  <div class="container header-main">
    <button class="hdr-btn menu-toggle" data-open-drawer="nav-drawer" aria-label="Open menu"><?= icon('menu', 24) ?></button>
    <a href="<?= site_url('/') ?>" class="brand" aria-label="<?= esc(setting('store_name'), 'attr') ?> home">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="<?= esc(setting('store_name'), 'attr') ?>" width="92" height="52">
      <span class="brand-word">VERSATILE <span>PRODUCTS</span></span>
    </a>
    <div class="header-search" role="search">
      <form action="<?= site_url('shop') ?>" method="get" autocomplete="off">
        <?= icon('search', 18, 'icon-search') ?>
        <label for="site-search" class="sr-only">Search products</label>
        <input id="site-search" class="input" type="search" name="q" value="<?= esc(service('request')->getGet('q') ?? '', 'attr') ?>" placeholder="Search cleaners, degreasers, sizes…" aria-autocomplete="list" aria-controls="suggest">
      </form>
      <div class="suggest" id="suggest" role="listbox"></div>
    </div>
    <div class="header-actions">
      <a href="<?= site_url($user ? 'account' : 'account/login') ?>" class="hdr-btn" aria-label="Account">
        <?= icon('user', 22) ?>
        <span class="lbl"><small><?= $user ? 'Hi, ' . esc($user['first_name']) : 'Sign in' ?></small>Account</span>
      </a>
      <a href="<?= site_url('wishlist') ?>" class="hdr-btn" aria-label="Wishlist">
        <?= icon('heart', 22) ?>
        <span class="count-badge" data-count-wish data-count="<?= $wishCount ?>"><?= $wishCount ?></span>
      </a>
      <a href="<?= site_url('cart') ?>" class="hdr-btn" data-open-drawer="cart-drawer" aria-label="Cart">
        <?= icon('cart', 22) ?>
        <span class="count-badge" data-count-cart data-count="<?= $cartCount ?>"><?= $cartCount ?></span>
        <span class="lbl"><small>Your</small>Cart</span>
      </a>
    </div>
  </div>
  <nav class="nav-bar" aria-label="Main">
    <div class="container">
      <ul class="main-nav">
        <li><a href="<?= site_url('/') ?>" class="<?= $seg === '' ? 'is-active' : '' ?>">Home</a></li>
        <li class="has-mega">
          <a href="<?= site_url('shop') ?>" class="<?= in_array($seg, ['shop', 'product'], true) ? 'is-active' : '' ?>">Shop <?= icon('chevron-down', 14) ?></a>
          <div class="mega">
            <?php foreach ($cats as $c): ?>
              <a href="<?= site_url('shop/category/' . $c['slug']) ?>">
                <span class="ic"><?= icon($c['icon'] ?: 'box', 20) ?></span>
                <div><strong><?= esc($c['name']) ?></strong><span><?= (int) $c['product_count'] ?> products</span></div>
              </a>
            <?php endforeach ?>
            <div class="mega-foot">
              <a href="<?= site_url('shop') ?>" class="link-arrow" style="padding:0">Browse full catalogue <?= icon('arrow-right', 14) ?></a>
              <a href="<?= site_url('shop?concentrate=1') ?>" class="pill" style="padding:4px 10px">Concentrates only</a>
            </div>
          </div>
        </li>
        <li><a href="<?= site_url('quick-order') ?>" class="<?= $seg === 'quick-order' ? 'is-active' : '' ?>">Bulk order</a></li>
        <?php if ((int) setting('bundle_enabled', 1)): ?><li><a href="<?= site_url('build-a-bundle') ?>" class="<?= $seg === 'build-a-bundle' ? 'is-active' : '' ?>">Build a bundle <span class="nav-new">NEW</span></a></li><?php endif ?>
        <li class="has-mega">
          <a href="<?= site_url('kit-builder') ?>" class="<?= in_array($seg, ['kit-builder', 'tools', 'sds', 'compare'], true) ? 'is-active' : '' ?>">Business tools <?= icon('chevron-down', 14) ?></a>
          <div class="mega" style="width:520px">
            <a href="<?= site_url('kit-builder') ?>"><span class="ic"><?= icon('sparkles', 20) ?></span><div><strong>Facility kit builder</strong><span>A monthly kit for your site type &amp; headcount</span></div></a>
            <a href="<?= site_url('tools/dilution-calculator') ?>"><span class="ic"><?= icon('calculator', 20) ?></span><div><strong>Dilution calculator</strong><span>True cost per litre of concentrates</span></div></a>
            <a href="<?= site_url('sds') ?>"><span class="ic"><?= icon('file', 20) ?></span><div><strong>SDS library</strong><span>Safety Data Sheets for compliance</span></div></a>
            <a href="<?= site_url('compare') ?>"><span class="ic"><?= icon('compare', 20) ?></span><div><strong>Compare products</strong><span>Side by side, incl. cost per litre</span></div></a>
            <a href="<?= site_url('quote') ?>"><span class="ic"><?= icon('clipboard', 20) ?></span><div><strong>Request a quote</strong><span>For tenders &amp; large volumes</span></div></a>
            <a href="<?= site_url('account/register') ?>"><span class="ic"><?= icon('credit-card', 20) ?></span><div><strong>Business account</strong><span>30-day terms &amp; saved lists</span></div></a>
          </div>
        </li>
        <li><a href="<?= site_url('about') ?>" class="<?= $seg === 'about' ? 'is-active' : '' ?>">About</a></li>
        <li><a href="<?= site_url('contact') ?>" class="<?= $seg === 'contact' ? 'is-active' : '' ?>">Contact</a></li>
      </ul>
      <div class="nav-util">
        <a href="<?= site_url('compare') ?>"><?= icon('compare', 15) ?> Compare (<span data-count-compare data-count="<?= $cmpCount ?>"><?= $cmpCount ?></span>)</a>
        <a href="<?= site_url('track') ?>"><?= icon('truck', 15) ?> Track order</a>
        <a href="<?= site_url('quote') ?>"><?= icon('file', 15) ?> Request a quote</a>
      </div>
    </div>
  </nav>
</header>

<main id="main">
  <?php if ($f = flash()): ?><div class="container" style="padding-top:20px"><?= $f ?></div><?php endif ?>
  <?= $this->renderSection('content') ?>
</main>

<section class="newsletter">
  <div class="container">
    <div>
      <h3>Bulk-buy specials, straight to your inbox</h3>
      <p>Monthly product news, dosing tips and account-holder pricing. No spam — unsubscribe any time.</p>
    </div>
    <form action="<?= site_url('newsletter') ?>" method="post" data-ajax="reset">
      <?= csrf_field() ?>
      <label for="nl-email" class="sr-only">Email address</label>
      <input id="nl-email" class="input" type="email" name="email" placeholder="you@company.co.za" required>
      <button class="btn btn-primary" type="submit">Subscribe</button>
    </form>
  </div>
</section>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <img src="<?= base_url('assets/img/logo.png') ?>" alt="<?= esc(setting('store_name'), 'attr') ?>" loading="lazy">
        <p><?= esc(setting('store_tagline')) ?></p>
      </div>
      <div>
        <h4>Shop</h4>
        <ul>
          <?php foreach (array_slice($cats, 0, 5) as $c): ?>
            <li><a href="<?= site_url('shop/category/' . $c['slug']) ?>"><?= esc($c['name']) ?></a></li>
          <?php endforeach ?>
        </ul>
      </div>
      <div>
        <h4>Business tools</h4>
        <ul>
          <li><a href="<?= site_url('quick-order') ?>">Bulk order pad</a></li>
          <li><a href="<?= site_url('build-a-bundle') ?>">Build a bundle</a></li>
          <li><a href="<?= site_url('kit-builder') ?>">Facility kit builder</a></li>
          <li><a href="<?= site_url('tools/dilution-calculator') ?>">Dilution calculator</a></li>
          <li><a href="<?= site_url('sds') ?>">SDS library</a></li>
          <li><a href="<?= site_url('quote') ?>">Request a quote</a></li>
          <li><a href="<?= site_url('account/register') ?>">Open a business account</a></li>
        </ul>
      </div>
      <div>
        <h4>Help</h4>
        <ul>
          <li><a href="<?= site_url('track') ?>">Track your order</a></li>
          <li><a href="<?= site_url('shipping-returns') ?>">Delivery &amp; returns</a></li>
          <li><a href="<?= site_url('faq') ?>">FAQ</a></li>
          <li><a href="<?= site_url('about') ?>">About us</a></li>
          <li><a href="<?= site_url('contact') ?>">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul class="footer-contact">
          <li><?= icon('phone', 16) ?><a href="tel:<?= esc(preg_replace('/[^\d+]/', '', setting('store_phone')), 'attr') ?>"><?= esc(setting('store_phone')) ?></a></li>
          <li><?= icon('mail', 16) ?><a href="mailto:<?= esc(setting('store_email'), 'attr') ?>"><?= esc(setting('store_email')) ?></a></li>
          <li><?= icon('map-pin', 16) ?><span><?= esc(setting('store_address')) ?></span></li>
          <li><?= icon('clock', 16) ?><span><?= esc(setting('store_hours')) ?></span></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div>&copy; <?= date('Y') ?> <?= esc(setting('store_name')) ?>. All rights reserved. · <a href="<?= site_url('terms') ?>">Terms</a> · <a href="<?= site_url('privacy') ?>">Privacy (POPIA)</a></div>
      <div class="pay-logos" aria-label="Accepted payments"><span>VISA</span><span>MASTERCARD</span><span>INSTANT EFT</span><span>PAYFAST</span><span>ON ACCOUNT</span></div>
    </div>
  </div>
</footer>

<div class="overlay" tabindex="-1"></div>

<aside class="drawer" id="cart-drawer" aria-hidden="true" aria-label="Shopping cart">
  <div class="drawer-head">
    <h3>Your cart</h3>
    <button class="icon-btn" data-close-drawer aria-label="Close cart"><?= icon('x', 18) ?></button>
  </div>
  <div class="drawer-content" style="display:flex;flex-direction:column;flex:1;min-height:0">
    <div class="drawer-body"><div class="empty" style="padding:40px 0">Loading…</div></div>
  </div>
</aside>

<aside class="drawer left" id="nav-drawer" aria-hidden="true" aria-label="Menu">
  <div class="drawer-head">
    <img src="<?= base_url('assets/img/logo.png') ?>" alt="" style="height:40px">
    <button class="icon-btn" data-close-drawer aria-label="Close menu"><?= icon('x', 18) ?></button>
  </div>
  <div class="drawer-body mobile-nav">
    <a href="<?= site_url('/') ?>"><?= icon('home', 18) ?> Home</a>
    <a href="<?= site_url('shop') ?>"><?= icon('grid', 18) ?> Shop all</a>
    <div class="sub">
      <?php foreach ($cats as $c): ?><a href="<?= site_url('shop/category/' . $c['slug']) ?>"><?= esc($c['name']) ?></a><?php endforeach ?>
    </div>
    <a href="<?= site_url('quick-order') ?>"><?= icon('list', 18) ?> Bulk order</a>
    <a href="<?= site_url('build-a-bundle') ?>"><?= icon('box', 18) ?> Build a bundle</a>
    <a href="<?= site_url('kit-builder') ?>"><?= icon('box', 18) ?> Kit builder</a>
    <a href="<?= site_url('tools/dilution-calculator') ?>"><?= icon('calculator', 18) ?> Dilution calculator</a>
    <a href="<?= site_url('sds') ?>"><?= icon('file', 18) ?> SDS library</a>
    <a href="<?= site_url('compare') ?>"><?= icon('compare', 18) ?> Compare</a>
    <a href="<?= site_url('track') ?>"><?= icon('truck', 18) ?> Track order</a>
    <a href="<?= site_url('quote') ?>"><?= icon('clipboard', 18) ?> Request a quote</a>
    <a href="<?= site_url('about') ?>"><?= icon('info', 18) ?> About</a>
    <a href="<?= site_url('contact') ?>"><?= icon('mail', 18) ?> Contact</a>
    <a href="<?= site_url($user ? 'account' : 'account/login') ?>"><?= icon('user', 18) ?> <?= $user ? 'My account' : 'Sign in / Register' ?></a>
  </div>
</aside>

<script src="<?= asset('assets/js/store.js') ?>" defer></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
