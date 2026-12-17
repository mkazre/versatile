<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
  <div class="panel-h"><div class="tabs-mini">
    <?php foreach (['' => 'All', 'new' => 'New', 'sent' => 'Sent', 'accepted' => 'Accepted', 'declined' => 'Declined'] as $k => $l): ?><a class="<?= (string) $status === $k ? 'on' : '' ?>" href="?status=<?= $k ?>"><?= $l ?></a><?php endforeach ?>
  </div></div>
  <table class="table">
    <thead><tr><th>Quote</th><th>Customer</th><th>Lines</th><th class="text-right">Indicative</th><th class="text-right">Quoted</th><th>Status</th><th>Received</th></tr></thead>
    <tbody>
    <?php foreach ($quotes as $q): ?>
      <tr><td><a href="<?= site_url('admin/quotes/' . $q['id']) ?>"><strong><?= esc($q['quote_number']) ?></strong></a></td>
      <td><?= esc($q['name']) ?><div class="xs muted"><?= esc($q['company'] ?: $q['email']) ?></div></td>
      <td><?= count(json_decode($q['items'] ?? '[]', true) ?: []) ?></td>
      <td class="text-right"><?= money($q['subtotal']) ?></td><td class="text-right"><?= $q['quoted_total'] !== null ? money($q['quoted_total']) : '—' ?></td>
      <td><?= status_badge($q['status']) ?></td><td class="small"><?= time_ago($q['created_at']) ?></td></tr>
    <?php endforeach ?>
    <?php if (! $quotes): ?><tr><td colspan="7" class="empty-sm">No quote requests.</td></tr><?php endif ?>
    </tbody>
  </table>
</div>
<?= $this->endSection() ?>
