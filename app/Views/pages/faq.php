<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $faqs = [
    'Ordering & accounts' => [
        ['Do I need an account to order?', 'No — you can check out as a guest. An account lets you reorder past orders in one click, save shopping lists for each site, keep an address book and apply for 30-day payment terms.'],
        ['How do 30-day business accounts work?', 'Register, add your company details and apply from your account dashboard. Once approved, "Pay on account" appears at checkout and we invoice you monthly. Credit limits are set per account.'],
        ['Can I get a formal quote for procurement?', 'Yes. Add products to your cart and choose "Request a formal quote", or use the quote form directly. We reply with a quote valid for ' . (int) setting('quote_validity_days', 14) . ' days.'],
        ['How does volume pricing work?', 'Discounts apply automatically per product line when you order 6, 12 or 24+ units of the same size. You will see the saving in your cart.'],
    ],
    'Delivery & collection' => [
        ['Where do you deliver?', 'All nine provinces via our courier network. Gauteng metro orders over ' . money(setting('free_shipping_threshold', 2500), false) . ' ship free. See Delivery & returns for rates by province.'],
        ['How fast is dispatch?', 'In-stock orders placed before 1pm on a business day are dispatched the same day. Delivery normally takes 1–5 business days depending on province.'],
        ['Can I collect?', 'Yes — choose "Collect" at checkout. We will notify you when your order is ready, usually within one business day.'],
    ],
    'Products & safety' => [
        ['What does "concentrate" mean?', 'Concentrates are diluted with water before use, so one container makes many litres of solution. Use our dilution calculator to see the true cost per litre.'],
        ['Where do I find Safety Data Sheets?', 'Every product has an SDS. Download it from the product page or the SDS library, or request it and we will email it.'],
        ['Can I mix products?', 'Never mix cleaning chemicals — especially bleach with acids or ammonia-based products. Always follow the label and SDS.'],
    ],
    'Payments' => [
        ['Which payment methods do you accept?', 'Card and Instant EFT via PayFast, manual EFT (bank transfer), pay on account for approved businesses, and pay on collection.'],
        ['Will I get a VAT invoice?', 'Yes. A tax invoice with your company and VAT number is available from your order confirmation, account and tracking page.'],
    ],
]; ?>
<div class="container-sm" style="padding-bottom:72px">
  <div class="page-head">
    <?= view('partials/crumbs', ['items' => ['FAQ' => null]]) ?>
    <h1>Frequently asked questions</h1>
    <p>Can't find your answer? <a href="<?= site_url('contact') ?>">Contact our team</a>.</p>
  </div>
  <div class="faq">
    <?php foreach ($faqs as $group => $items): ?>
      <h3 class="mt-3"><?= esc($group) ?></h3>
      <?php foreach ($items as [$q, $a]): ?><details><summary><?= esc($q) ?></summary><p><?= esc($a) ?></p></details><?php endforeach ?>
    <?php endforeach ?>
  </div>
</div>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_merge(...array_map(static fn ($items) => array_map(static fn ($x) => ['@type' => 'Question', 'name' => $x[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $x[1]]], $items), array_values($faqs)))], JSON_UNESCAPED_SLASHES) ?></script>
<?= $this->endSection() ?>
