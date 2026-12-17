<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-sm" style="max-width:520px;padding:56px var(--gutter) 80px">
  <div class="card">
    <h1 style="font-size:26px">Reset your password</h1>
    <p class="muted">Enter your account email and we'll send a secure link (valid for 1 hour).</p>
    <form action="<?= site_url('account/forgot') ?>" method="post">
      <?= csrf_field() ?>
      <div class="field"><label for="f-email">Email</label><input id="f-email" class="input" type="email" name="email" required autofocus></div>
      <button class="btn btn-primary btn-block" type="submit">Send reset link</button>
    </form>
    <p class="text-center small mt-2"><a href="<?= site_url('account/login') ?>">Back to sign in</a></p>
  </div>
</div>
<?= $this->endSection() ?>
