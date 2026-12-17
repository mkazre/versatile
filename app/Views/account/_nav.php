<?php $u = auth_user(); $seg = service('uri')->getSegment(2); ?>
<aside class="account-nav">
  <div class="who"><strong><?= esc($u['first_name'] . ' ' . $u['last_name']) ?></strong><span><?= esc($u['company'] ?: $u['email']) ?></span>
    <?php if ($u['account_status'] === 'approved'): ?><div class="mt-1"><span class="badge badge-green"><?= icon('check', 11) ?> Business account</span></div><?php endif ?>
  </div>
  <?php foreach ([
      '' => ['home', 'Dashboard'], 'orders' => ['package-check', 'Orders'], 'lists' => ['list', 'Saved lists'], 'quotes' => ['clipboard', 'Quotes'],
      'addresses' => ['map-pin', 'Addresses'], 'profile' => ['settings', 'Profile & security'],
  ] as $k => [$ic, $label]): ?>
    <a href="<?= site_url('account' . ($k ? '/' . $k : '')) ?>" class="<?= ($seg ?? '') === $k ? 'is-active' : '' ?>"><?= icon($ic, 18) ?> <?= $label ?></a>
  <?php endforeach ?>
  <a href="<?= site_url('wishlist') ?>"><?= icon('heart', 18) ?> Wishlist</a>
  <?php if (is_admin()): ?><a href="<?= site_url('admin') ?>"><?= icon('grid', 18) ?> Admin panel</a><?php endif ?>
  <a href="<?= site_url('account/logout') ?>"><?= icon('logout', 18) ?> Sign out</a>
</aside>
