<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
  <table class="table">
    <thead><tr><th></th><th>From</th><th>Topic</th><th>Message</th><th>Received</th></tr></thead>
    <tbody>
    <?php foreach ($messages as $m): ?>
      <tr style="<?= $m['is_read'] ? '' : 'font-weight:600' ?>">
        <td><?= $m['is_read'] ? '' : '<span class="badge badge-blue">New</span>' ?></td>
        <td><a href="<?= site_url('admin/messages/' . $m['id']) ?>"><?= esc($m['name']) ?></a><div class="xs muted"><?= esc($m['company'] ?: $m['email']) ?></div></td>
        <td><?= esc($m['topic'] ?: 'General') ?></td>
        <td class="small muted"><?= esc(character_limiter((string) $m['message'], 80)) ?></td>
        <td class="small nowrap"><?= time_ago($m['created_at']) ?></td>
      </tr>
    <?php endforeach ?>
    <?php if (! $messages): ?><tr><td colspan="5" class="empty-sm">Inbox is empty.</td></tr><?php endif ?>
    </tbody>
  </table>
</div>
<?= $this->endSection() ?>
