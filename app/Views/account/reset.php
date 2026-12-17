<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-sm" style="max-width:520px;padding:56px var(--gutter) 80px">
  <div class="card">
    <h1 style="font-size:26px">Choose a new password</h1>
    <form action="<?= site_url('account/reset/' . $token) ?>" method="post">
      <?= csrf_field() ?>
      <div class="field"><label for="n-pw">New password</label><input id="n-pw" class="input" type="password" name="password" required minlength="8" autocomplete="new-password"></div>
      <div class="field"><label for="n-pw2">Confirm password</label><input id="n-pw2" class="input" type="password" name="password_confirm" required autocomplete="new-password"></div>
      <button class="btn btn-primary btn-block" type="submit">Update password</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
