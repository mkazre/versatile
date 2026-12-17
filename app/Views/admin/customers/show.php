<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('admin/customers') ?>" class="link-arrow mb-2"><?= icon('chevron-left', 14) ?> All customers</a>
<div class="two-col mt-2">
  <div>
    <div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
      <div class="stat"><div class="l">Orders</div><div class="n"><?= count($orders) ?></div></div>
      <div class="stat"><div class="l">Lifetime spend</div><div class="n"><?= money(array_sum(array_map(static fn ($o) => in_array($o['status'], ['cancelled', 'refunded'], true) ? 0 : $o['grand_total'], $orders)), false) ?></div></div>
      <div class="stat"><div class="l">On-account owing</div><div class="n"><?= money($owing, false) ?></div></div>
    </div>
    <div class="panel">
      <div class="panel-h"><h3>Orders</h3></div>
      <table class="table">
        <thead><tr><th>Order</th><th>Date</th><th>Status</th><th>Payment</th><th class="text-right">Total</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
          <tr><td><a href="<?= site_url('admin/orders/' . $o['id']) ?>"><strong><?= esc($o['order_number']) ?></strong></a></td><td><?= fmt_date($o['created_at']) ?></td><td><?= status_badge($o['status']) ?></td><td><?= status_badge($o['payment_status']) ?></td><td class="text-right"><?= money($o['grand_total']) ?></td></tr>
        <?php endforeach ?>
        <?php if (! $orders): ?><tr><td colspan="5" class="empty-sm">No orders yet.</td></tr><?php endif ?>
        </tbody>
      </table>
    </div>
  </div>
  <div>
    <div class="panel"><div class="panel-h"><h3>Details</h3></div>
      <dl class="panel-b kv">
        <dt>Email</dt><dd><a href="mailto:<?= esc($u['email'], 'attr') ?>"><?= esc($u['email']) ?></a></dd>
        <dt>Phone</dt><dd><?= esc($u['phone'] ?: '—') ?></dd>
        <dt>Company</dt><dd><?= esc($u['company'] ?: '—') ?></dd>
        <dt>VAT no</dt><dd><?= esc($u['vat_number'] ?: '—') ?></dd>
        <dt>Marketing</dt><dd><?= $u['marketing_opt_in'] ? 'Opted in' : 'No' ?></dd>
        <dt>Joined</dt><dd><?= fmt_date($u['created_at']) ?></dd>
        <dt>Last login</dt><dd><?= time_ago($u['last_login_at']) ?></dd>
      </dl>
    </div>
    <form class="panel" action="<?= site_url('admin/customers/' . $u['id']) ?>" method="post">
      <?= csrf_field() ?>
      <div class="panel-h"><h3>Business account</h3><?= $u['account_status'] === 'pending' ? '<span class="badge badge-amber">Application pending</span>' : '' ?></div>
      <div class="panel-b">
        <div class="field"><label>Pay-on-account status</label><select class="select" name="account_status"><?php foreach (['none' => 'Not enabled', 'pending' => 'Pending review', 'approved' => 'Approved (30-day terms)'] as $k => $l): ?><option value="<?= $k ?>" <?= $u['account_status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
        <div class="field"><label>Credit limit (R)</label><input class="input" type="number" step="100" min="0" name="credit_limit" value="<?= (float) $u['credit_limit'] ?>"><span class="hint">0 = no limit enforced.</span></div>
        <label class="switch">Account active (can sign in) <input type="checkbox" name="is_active" value="1" <?= $u['is_active'] ? 'checked' : '' ?>></label>
        <button class="btn btn-primary btn-block mt-2" type="submit">Save</button>
        <p class="hint mt-1">Approving emails the customer automatically.</p>
      </div>
    </form>
    <?php if ($addresses): ?><div class="panel"><div class="panel-h"><h3>Addresses</h3></div><div class="panel-b">
      <?php foreach ($addresses as $a): ?><div class="note-item"><strong><?= esc($a['label'] ?: 'Address') ?></strong><small><?= esc($a['line1'] . ', ' . $a['city'] . ', ' . $a['province'] . ' ' . $a['postal_code']) ?></small></div><?php endforeach ?>
    </div></div><?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
