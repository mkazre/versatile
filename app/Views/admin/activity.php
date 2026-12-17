<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
  <div class="panel-h"><h3>Audit trail</h3><span class="small muted">Last 300 staff actions</span></div>
  <table class="table"><thead><tr><th>When</th><th>Who</th><th>Action</th><th>Target</th><th>Details</th><th>IP</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td class="nowrap small"><?= fmt_date($r['created_at'], 'j M H:i') ?></td><td><?= esc(trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')) ?: 'System') ?></td>
    <td><code><?= esc($r['action']) ?></code></td><td class="small"><?= esc($r['entity']) ?><?= $r['entity_id'] ? ' #' . (int) $r['entity_id'] : '' ?></td>
    <td class="small muted"><?= esc(character_limiter((string) $r['details'], 90)) ?></td><td class="small muted"><?= esc($r['ip_address']) ?></td></tr>
  <?php endforeach ?>
  <?php if (! $rows): ?><tr><td colspan="6" class="empty-sm">No activity recorded yet.</td></tr><?php endif ?>
  </tbody></table>
</div>
<?= $this->endSection() ?>
