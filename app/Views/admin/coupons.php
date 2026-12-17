<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php $e = $edit ?? []; $d = static fn ($k, $f = '') => old($k, $e[$k] ?? $f); ?>
<div class="two-col">
  <div class="panel">
    <div class="panel-h"><h3>Promo codes</h3></div>
    <table class="table">
      <thead><tr><th>Code</th><th>Discount</th><th>Rules</th><th>Used</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($coupons as $c):
          $expired = $c['expires_at'] && $c['expires_at'] < now_dt(); ?>
        <tr>
          <td><strong style="font-family:monospace;font-size:14px"><?= esc($c['code']) ?></strong><div class="xs muted"><?= esc($c['description']) ?></div></td>
          <td><?= $c['type'] === 'percent' ? (float) $c['value'] . '% off' : ($c['type'] === 'fixed' ? money($c['value']) . ' off' : 'Free delivery') ?></td>
          <td class="small"><?= (float) $c['min_spend'] > 0 ? 'Min ' . money($c['min_spend'], false) : 'No minimum' ?><?= $c['per_customer_limit'] ? '<br>' . (int) $c['per_customer_limit'] . '× per customer' : '' ?><?= $c['expires_at'] ? '<br>Until ' . fmt_date($c['expires_at']) : '' ?></td>
          <td><?= (int) $c['used_count'] ?><?= $c['max_uses'] ? ' / ' . (int) $c['max_uses'] : '' ?></td>
          <td><?= ! $c['is_active'] ? '<span class="badge badge-grey">Off</span>' : ($expired ? '<span class="badge badge-red">Expired</span>' : '<span class="badge badge-green">Active</span>') ?></td>
          <td class="text-right nowrap"><a class="btn btn-soft btn-xs" href="?edit=<?= $c['id'] ?>">Edit</a>
            <form action="<?= site_url('admin/coupons/' . $c['id'] . '/delete') ?>" method="post" style="display:inline" data-confirm="Delete <?= esc($c['code'], 'attr') ?>?"><?= csrf_field() ?><button class="btn btn-danger btn-xs">Delete</button></form></td>
        </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <form class="panel" action="<?= site_url('admin/coupons') ?>" method="post">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) ($e['id'] ?? 0) ?>">
    <div class="panel-h"><h3><?= $e ? 'Edit ' . esc($e['code']) : 'New coupon' ?></h3></div>
    <div class="panel-b">
      <div class="field"><label>Code</label><input class="input" name="code" value="<?= esc($d('code'), 'attr') ?>" style="text-transform:uppercase" required></div>
      <div class="field"><label>Description (shown to customer)</label><input class="input" name="description" value="<?= esc($d('description'), 'attr') ?>"></div>
      <div class="form-row">
        <div class="field"><label>Type</label><select class="select" name="type"><?php foreach (['percent' => '% off items', 'fixed' => 'R off items', 'free_shipping' => 'Free delivery'] as $k => $l): ?><option value="<?= $k ?>" <?= $d('type', 'percent') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
        <div class="field"><label>Value</label><input class="input" name="value" value="<?= esc((string) $d('value'), 'attr') ?>" inputmode="decimal"></div>
      </div>
      <div class="form-row">
        <div class="field"><label>Minimum spend (R)</label><input class="input" name="min_spend" value="<?= esc((string) $d('min_spend', 0), 'attr') ?>"></div>
        <div class="field"><label>Total uses limit</label><input class="input" name="max_uses" value="<?= esc((string) $d('max_uses'), 'attr') ?>" placeholder="unlimited"></div>
      </div>
      <div class="form-row">
        <div class="field"><label>Starts</label><input class="input" type="date" name="starts_at" value="<?= ! empty($e['starts_at']) ? date('Y-m-d', strtotime($e['starts_at'])) : '' ?>"></div>
        <div class="field"><label>Expires</label><input class="input" type="date" name="expires_at" value="<?= ! empty($e['expires_at']) ? date('Y-m-d', strtotime($e['expires_at'])) : '' ?>"></div>
      </div>
      <div class="field"><label>Uses per customer</label><input class="input" name="per_customer_limit" value="<?= esc((string) $d('per_customer_limit'), 'attr') ?>" placeholder="unlimited"></div>
      <label class="switch">Active <input type="checkbox" name="is_active" value="1" <?= $d('is_active', 1) ? 'checked' : '' ?>></label>
      <div class="flex mt-2"><button class="btn btn-primary" type="submit">Save coupon</button><?php if ($e): ?><a class="btn btn-ghost" href="<?= site_url('admin/coupons') ?>">Cancel</a><?php endif ?></div>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
