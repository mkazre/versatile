<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<form method="post" action="<?= site_url('admin/settings') ?>">
  <?= csrf_field() ?>
  <div class="two-col-even">
    <?php foreach ($groups as $group => $fields): ?>
      <div class="panel" id="<?= url_title($group, '-', true) ?>">
        <div class="panel-h"><h3><?= $group === 'PayFast' ? icon('credit-card', 16) . ' ' : '' ?><?= esc($group) ?></h3>
          <?php if ($group === 'PayFast'): ?><a class="small" href="https://my.payfast.io" target="_blank" rel="noopener">PayFast dashboard ↗</a><?php endif ?></div>
        <div class="panel-b">
          <?php if ($group === 'PayFast'): ?>
            <div class="mb-2">
              <?php foreach ($payfast as $d): ?>
                <div class="flex mb-1 small" style="align-items:flex-start"><span style="color:<?= $d['ok'] ? 'var(--ok)' : 'var(--warn)' ?>"><?= icon($d['ok'] ? 'check-circle' : 'alert', 16) ?></span><div><strong><?= esc($d['label']) ?>:</strong> <?= esc($d['detail']) ?></div></div>
              <?php endforeach ?>
            </div>
            <p class="hint mb-2">In your PayFast dashboard set <em>Settings › Security › Passphrase</em> to the same value below. Payments are confirmed by PayFast's ITN callback to <code><?= site_url('payfast/itn') ?></code> — signature, amount, source IP (live) and a server-to-server check are all verified before an order is marked paid.</p>
          <?php endif ?>
          <?php foreach ($fields as $key => [$label, $type]): $val = setting($key, ''); ?>
            <?php if ($type === 'bool'): ?>
              <label class="switch"><?= esc($label) ?> <input type="checkbox" name="<?= $key ?>" value="1" <?= (int) $val ? 'checked' : '' ?>></label>
            <?php elseif ($type === 'textarea'): ?>
              <div class="field"><label><?= esc($label) ?></label><textarea class="textarea" name="<?= $key ?>" rows="5"><?= esc($val) ?></textarea></div>
            <?php elseif ($type === 'secret'): ?>
              <div class="field"><label><?= esc($label) ?></label><input class="input" type="password" name="<?= $key ?>" value="" autocomplete="new-password" placeholder="<?= $val !== '' ? '•••••••• (saved — leave blank to keep)' : 'not set' ?>"></div>
            <?php else: ?>
              <div class="field"><label><?= esc($label) ?></label><input class="input" type="<?= $type === 'number' ? 'number' : 'text' ?>" step="any" name="<?= $key ?>" value="<?= esc($val, 'attr') ?>"></div>
            <?php endif ?>
          <?php endforeach ?>
          <?php if ($group === 'PayFast'): ?><label class="check mt-2"><input type="checkbox" name="clear_payfast" value="1"> Clear saved PayFast credentials (revert to public sandbox merchant)</label><?php endif ?>
        </div>
      </div>
    <?php endforeach ?>
    <div class="panel"><div class="panel-h"><h3>More settings</h3></div><div class="panel-b stack">
      <a class="link-arrow" href="<?= site_url('admin/bulk-pricing') ?>"><?= icon('percent', 15) ?> Bulk pricing &amp; bundle builder</a>
      <a class="link-arrow" href="<?= site_url('admin/shipping') ?>"><?= icon('truck', 15) ?> Shipping zones &amp; rates</a>
      <a class="link-arrow" href="<?= site_url('admin/coupons') ?>"><?= icon('tag', 15) ?> Coupons</a>
      <a class="link-arrow" href="<?= site_url('admin/staff') ?>"><?= icon('user', 15) ?> Staff accounts</a>
    </div></div>
  </div>
  <div class="sticky-save"><button class="btn btn-primary" type="submit"><?= icon('check', 15) ?> Save settings</button></div>
</form>
<?= $this->endSection() ?>
