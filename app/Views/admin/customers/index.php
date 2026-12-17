<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
  <div class="panel-h">
    <form class="filters-bar" method="get">
      <input class="input" name="q" value="<?= esc($g['q'] ?? '', 'attr') ?>" placeholder="Name, email or company…">
      <select class="select" name="account" data-autosubmit><?php foreach (['' => 'All accounts', 'approved' => 'Business (approved)', 'pending' => 'Applications pending', 'none' => 'Standard'] as $k => $l): ?><option value="<?= $k ?>" <?= ($g['account'] ?? '') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select>
      <button class="btn btn-soft btn-sm" type="submit">Filter</button>
    </form>
    <a class="btn btn-soft btn-sm" href="<?= site_url('admin/customers/export') ?>"><?= icon('download', 14) ?> Export CSV</a>
  </div>
  <div class="table-wrap" style="border:0;border-radius:0">
    <table class="table">
      <thead><tr><th>Customer</th><th>Company</th><th>Account</th><th class="text-right">Orders</th><th class="text-right">Lifetime spend</th><th>Joined</th></tr></thead>
      <tbody>
      <?php foreach ($customers as $c): ?>
        <tr>
          <td><a href="<?= site_url('admin/customers/' . $c['id']) ?>"><strong><?= esc($c['first_name'] . ' ' . $c['last_name']) ?></strong></a><div class="xs muted"><?= esc($c['email']) ?></div></td>
          <td><?= esc($c['company'] ?: '—') ?><?= $c['vat_number'] ? '<div class="xs muted">VAT ' . esc($c['vat_number']) . '</div>' : '' ?></td>
          <td><?= $c['account_status'] === 'none' ? '<span class="muted small">Standard</span>' : status_badge($c['account_status'] === 'pending' ? 'pending' : 'approved') ?><?= $c['is_active'] ? '' : ' <span class="badge badge-red">Disabled</span>' ?></td>
          <td class="text-right"><?= (int) $c['order_count'] ?></td>
          <td class="text-right"><strong><?= money($c['spent']) ?></strong></td>
          <td class="nowrap small"><?= fmt_date($c['created_at']) ?></td>
        </tr>
      <?php endforeach ?>
      <?php if (! $customers): ?><tr><td colspan="6" class="empty-sm">No customers found.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
