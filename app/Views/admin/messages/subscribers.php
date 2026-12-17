<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
  <div class="panel-h"><h3><?= count($rows) ?> subscribers</h3><a class="btn btn-soft btn-sm" href="?export=1"><?= icon('download', 14) ?> Export CSV</a></div>
  <table class="table"><thead><tr><th>Email</th><th>Source</th><th>Subscribed</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr><td><?= esc($r['email']) ?></td><td><?= esc($r['source']) ?></td><td><?= fmt_date($r['created_at']) ?></td></tr><?php endforeach ?>
  <?php if (! $rows): ?><tr><td colspan="3" class="empty-sm">No subscribers yet.</td></tr><?php endif ?>
  </tbody></table>
</div>
<?= $this->endSection() ?>
