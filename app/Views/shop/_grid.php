<?php if (! $result['items']): ?>
  <div class="empty">
    <div class="ic"><?= icon('search', 28) ?></div>
    <h3>No products match your search or filters</h3>
    <p>Try a broader search, or browse the <a href="<?= site_url('shop') ?>">full catalogue</a>. Can't find it? <a href="<?= site_url('quote') ?>">Request a quote</a> and we'll source it.</p>
  </div>
<?php else: ?>
  <div class="product-grid">
    <?php foreach ($result['items'] as $p): ?><?= view('partials/product_card', ['p' => $p, 'wish' => $wish ?? [], 'compare' => $compare ?? []]) ?><?php endforeach ?>
  </div>
<?php endif ?>
