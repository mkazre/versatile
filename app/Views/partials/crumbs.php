<?php /** @var array $items [label => url|null] */ ?>
<nav class="crumbs" aria-label="Breadcrumb">
  <a href="<?= site_url('/') ?>">Home</a>
  <?php foreach ($items as $label => $href): ?>
    <span class="sep">/</span>
    <?php if ($href): ?><a href="<?= esc($href, 'attr') ?>"><?= esc($label) ?></a><?php else: ?><span aria-current="page"><?= esc($label) ?></span><?php endif ?>
  <?php endforeach ?>
</nav>
<script type="application/ld+json"><?php
$list = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')]];
$i = 2;
foreach ($items as $label => $href) {
    $list[] = ['@type' => 'ListItem', 'position' => $i++, 'name' => $label] + ($href ? ['item' => $href] : []);
}
echo json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list], JSON_UNESCAPED_SLASHES);
?></script>
