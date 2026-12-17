<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-md" style="padding-bottom:72px">
  <div class="page-head">
    <?= view('partials/crumbs', ['items' => ['Request a quote' => null]]) ?>
    <h1>Request a formal quote</h1>
    <p>For procurement sign-off, tenders or large volumes. We'll reply with a formal quote valid for <?= (int) setting('quote_validity_days', 14) ?> days, usually within one business day.</p>
  </div>
  <?php if ($done = session()->getFlashdata('quote_done')): ?>
    <div class="card text-center" style="padding:48px">
      <div class="empty" style="padding:0"><div class="ic" style="background:var(--ok-50);color:var(--ok)"><?= icon('check', 28) ?></div>
      <h3>Quote request <?= esc($done) ?> received</h3><p>A copy has been emailed to you. A sales consultant will be in touch shortly.</p>
      <a class="btn btn-primary" href="<?= site_url('shop') ?>">Back to shop</a></div>
    </div>
  <?php else: ?>
  <div class="checkout-layout">
    <form action="<?= site_url('quote') ?>" method="post" class="card">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="field"><label for="q-name">Full name <span class="req">*</span></label><input id="q-name" class="input" name="name" value="<?= esc(old('name', $user ? $user['first_name'] . ' ' . $user['last_name'] : ''), 'attr') ?>" required></div>
        <div class="field"><label for="q-company">Company</label><input id="q-company" class="input" name="company" value="<?= esc(old('company', $user['company'] ?? ''), 'attr') ?>"></div>
      </div>
      <div class="form-row">
        <div class="field"><label for="q-email">Email <span class="req">*</span></label><input id="q-email" class="input" type="email" name="email" value="<?= esc(old('email', $user['email'] ?? ''), 'attr') ?>" required></div>
        <div class="field"><label for="q-phone">Phone <span class="req">*</span></label><input id="q-phone" class="input" type="tel" name="phone" value="<?= esc(old('phone', $user['phone'] ?? ''), 'attr') ?>" required></div>
      </div>
      <div class="field"><label for="q-prov">Delivery province</label>
        <select id="q-prov" class="select" name="province"><option value="">Select…</option><?php foreach (provinces() as $pv): ?><option <?= old('province') === $pv ? 'selected' : '' ?>><?= esc($pv) ?></option><?php endforeach ?></select>
      </div>
      <div class="field"><label for="q-msg">Requirements<?= $sum['lines'] ? '' : ' <span class="req">*</span>' ?></label><textarea id="q-msg" class="textarea" name="message" rows="5" placeholder="Products, sizes and monthly volumes, number of sites, delivery frequency, any tender reference…"><?= esc(old('message')) ?></textarea></div>
      <?php if ($sum['lines']): ?><label class="check"><input type="checkbox" name="clear_cart" value="1"> Empty my cart after sending this request</label><?php endif ?>
      <button class="btn btn-primary btn-lg" type="submit"><?= icon('clipboard', 17) ?> Send quote request</button>
    </form>
    <aside class="summary">
      <h3>Products in this quote</h3>
      <?php if (! $sum['lines']): ?>
        <p class="muted small">Your cart is empty — describe what you need, or <a href="<?= site_url('quick-order') ?>">use the quick order pad</a> to add products first.</p>
      <?php else: ?>
        <?php foreach ($sum['lines'] as $l): ?>
          <div class="co-line"><div class="nm"><?= esc($l['name']) ?><small><?= esc($l['variant_label']) ?> × <?= $l['qty'] ?></small></div><strong><?= money($l['line_total']) ?></strong></div>
        <?php endforeach ?>
        <div class="sum-row total"><span>Indicative total</span><span><?= money($sum['items_after_volume']) ?></span></div>
        <p class="sum-note">Excludes delivery. Your formal quote may include additional account pricing.</p>
      <?php endif ?>
    </aside>
  </div>
  <?php endif ?>
</div>
<?= $this->endSection() ?>
