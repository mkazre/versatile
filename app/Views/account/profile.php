<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $f = static fn ($k) => old($k, $user[$k] ?? ''); ?>
<div class="container account-layout">
  <?= view('account/_nav') ?>
  <div>
    <h1 style="font-size:30px">Profile &amp; security</h1>
    <form action="<?= site_url('account/profile') ?>" method="post" class="card mb-3">
      <?= csrf_field() ?>
      <h3>Your details</h3>
      <div class="form-row">
        <div class="field"><label>First name</label><input class="input" name="first_name" value="<?= esc($f('first_name'), 'attr') ?>" required></div>
        <div class="field"><label>Last name</label><input class="input" name="last_name" value="<?= esc($f('last_name'), 'attr') ?>" required></div>
      </div>
      <div class="form-row">
        <div class="field"><label>Email</label><input class="input" type="email" name="email" value="<?= esc($f('email'), 'attr') ?>" required></div>
        <div class="field"><label>Mobile</label><input class="input" name="phone" value="<?= esc($f('phone'), 'attr') ?>"></div>
      </div>
      <div class="form-row">
        <div class="field"><label>Company</label><input class="input" name="company" value="<?= esc($f('company'), 'attr') ?>"></div>
        <div class="field"><label>VAT number</label><input class="input" name="vat_number" value="<?= esc($f('vat_number'), 'attr') ?>" placeholder="4xxxxxxxxx"></div>
      </div>
      <label class="check"><input type="checkbox" name="marketing" value="1" <?= $user['marketing_opt_in'] ? 'checked' : '' ?>> Email me product news and specials</label>
      <button class="btn btn-primary" type="submit">Save changes</button>
    </form>
    <form action="<?= site_url('account/password') ?>" method="post" class="card">
      <?= csrf_field() ?>
      <h3>Change password</h3>
      <div class="field"><label>Current password</label><input class="input" type="password" name="current_password" required autocomplete="current-password"></div>
      <div class="form-row">
        <div class="field"><label>New password</label><input class="input" type="password" name="password" required minlength="8" autocomplete="new-password"></div>
        <div class="field"><label>Confirm new password</label><input class="input" type="password" name="password_confirm" required autocomplete="new-password"></div>
      </div>
      <button class="btn btn-outline" type="submit">Update password</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
