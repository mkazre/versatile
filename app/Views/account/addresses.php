<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $a = $edit ?? []; $f = static fn ($k) => old($k, $a[$k] ?? ''); ?>
<div class="container account-layout">
  <?= view('account/_nav') ?>
  <div>
    <h1 style="font-size:30px">Address book</h1>
    <p class="muted">Save each site or branch for faster checkout.</p>
    <div class="grid grid-2 mb-4">
      <?php foreach ($addresses as $ad): ?>
        <div class="card">
          <div class="flex between"><strong style="color:var(--brand)"><?= esc($ad['label'] ?: 'Address') ?></strong><?= $ad['is_default'] ? '<span class="badge badge-green">Default</span>' : '' ?></div>
          <p class="small mt-1 mb-2" style="color:var(--ink-2)"><?= esc($ad['recipient']) ?><?= $ad['company'] ? ', ' . esc($ad['company']) : '' ?><br><?= esc($ad['line1']) ?><?= $ad['line2'] ? ', ' . esc($ad['line2']) : '' ?><br><?= esc($ad['city']) ?>, <?= esc($ad['province']) ?>, <?= esc($ad['postal_code']) ?><?= $ad['phone'] ? '<br>' . esc($ad['phone']) : '' ?></p>
          <div class="flex"><a class="btn btn-soft btn-xs" href="?edit=<?= $ad['id'] ?>"><?= icon('edit', 13) ?> Edit</a>
            <form action="<?= site_url('account/addresses/' . $ad['id'] . '/delete') ?>" method="post" data-confirm="Delete this address?"><?= csrf_field() ?><button class="btn btn-danger btn-xs" type="submit">Delete</button></form></div>
        </div>
      <?php endforeach ?>
    </div>
    <form action="<?= site_url('account/addresses') ?>" method="post" class="card">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($a['id'] ?? 0) ?>">
      <h3><?= $a ? 'Edit address' : 'Add an address' ?></h3>
      <div class="form-row">
        <div class="field"><label>Label</label><input class="input" name="label" value="<?= esc($f('label'), 'attr') ?>" placeholder="e.g. Head office, Branch 3"></div>
        <div class="field"><label>Recipient <span class="req">*</span></label><input class="input" name="recipient" value="<?= esc($f('recipient'), 'attr') ?>" required></div>
      </div>
      <div class="form-row">
        <div class="field"><label>Company</label><input class="input" name="company" value="<?= esc($f('company'), 'attr') ?>"></div>
        <div class="field"><label>Phone</label><input class="input" name="phone" value="<?= esc($f('phone'), 'attr') ?>"></div>
      </div>
      <div class="field"><label>Street address <span class="req">*</span></label><input class="input" name="line1" value="<?= esc($f('line1'), 'attr') ?>" required></div>
      <div class="field"><label>Suburb / complex</label><input class="input" name="line2" value="<?= esc($f('line2'), 'attr') ?>"></div>
      <div class="form-row-3">
        <div class="field"><label>City <span class="req">*</span></label><input class="input" name="city" value="<?= esc($f('city'), 'attr') ?>" required></div>
        <div class="field"><label>Province <span class="req">*</span></label><select class="select" name="province" required><option value="">Select…</option><?php foreach (provinces() as $pv): ?><option <?= $f('province') === $pv ? 'selected' : '' ?>><?= esc($pv) ?></option><?php endforeach ?></select></div>
        <div class="field"><label>Postal code <span class="req">*</span></label><input class="input" name="postal_code" value="<?= esc($f('postal_code'), 'attr') ?>" maxlength="4" required></div>
      </div>
      <label class="check"><input type="checkbox" name="is_default" value="1" <?= ! empty($a['is_default']) ? 'checked' : '' ?>> Make this my default address</label>
      <button class="btn btn-primary" type="submit">Save address</button>
      <?php if ($a): ?><a href="<?= site_url('account/addresses') ?>" class="btn btn-ghost">Cancel</a><?php endif ?>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
