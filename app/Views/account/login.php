<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="auth-wrap">
  <div class="auth-form">
    <h1 style="font-size:30px">Sign in</h1>
    <p class="muted">Welcome back. Sign in to reorder, track orders and use your business account.</p>
    <form action="<?= site_url('account/login') ?>" method="post">
      <?= csrf_field() ?>
      <div class="field"><label for="l-email">Email</label><input id="l-email" class="input" type="email" name="email" value="<?= esc(old('email'), 'attr') ?>" required autocomplete="email" autofocus></div>
      <div class="field"><label for="l-pass">Password <a href="<?= site_url('account/forgot') ?>" class="small" style="float:right;font-weight:500">Forgot password?</a></label><input id="l-pass" class="input" type="password" name="password" required autocomplete="current-password"></div>
      <button class="btn btn-primary btn-lg btn-block" type="submit">Sign in</button>
    </form>
    <p class="text-center mt-3 small">New here? <a href="<?= site_url('account/register') ?>"><strong>Create an account</strong></a></p>
  </div>
  <div class="auth-side">
    <h2>Your business account</h2>
    <ul>
      <li><?= icon('repeat', 18) ?> Reorder any past order in one click</li>
      <li><?= icon('list', 18) ?> Saved lists for every site or branch</li>
      <li><?= icon('credit-card', 18) ?> Apply for 30-day payment terms</li>
      <li><?= icon('printer', 18) ?> Download VAT invoices any time</li>
      <li><?= icon('truck', 18) ?> Saved delivery addresses</li>
    </ul>
  </div>
</div>
<?= $this->endSection() ?>
