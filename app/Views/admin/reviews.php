<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
  <div class="panel-h"><div class="tabs-mini"><?php foreach (['pending' => 'Awaiting moderation', 'approved' => 'Published', 'rejected' => 'Rejected', 'all' => 'All'] as $k => $l): ?><a class="<?= $status === $k ? 'on' : '' ?>" href="?status=<?= $k ?>"><?= $l ?></a><?php endforeach ?></div></div>
  <div class="panel-b">
    <?php foreach ($reviews as $r): ?>
      <div class="review" style="border-top:0;border-bottom:1px solid var(--border)">
        <div class="flex between flex-wrap">
          <div class="meta"><?= stars((float) $r['rating']) ?> <strong style="color:var(--ink)"><?= esc($r['name']) ?></strong> <span><?= esc($r['email']) ?></span> · on <a href="<?= site_url('product/' . $r['slug']) ?>" target="_blank"><?= esc($r['product_name']) ?></a> · <?= time_ago($r['created_at']) ?>
            <?= $r['is_verified'] ? '<span class="verified">' . icon('check-circle', 13) . ' Verified buyer</span>' : '<span class="badge badge-grey">Unverified</span>' ?> <?= status_badge($r['status']) ?></div>
          <form method="post" action="<?= site_url('admin/reviews/' . $r['id']) ?>" class="flex" style="gap:6px">
            <?= csrf_field() ?>
            <?php if ($r['status'] !== 'approved'): ?><button class="btn btn-primary btn-xs" name="action" value="approved">Approve</button><?php endif ?>
            <?php if ($r['status'] !== 'rejected'): ?><button class="btn btn-soft btn-xs" name="action" value="rejected">Reject</button><?php endif ?>
            <button class="btn btn-danger btn-xs" name="action" value="delete" onclick="return confirm('Delete permanently?')">Delete</button>
          </form>
        </div>
        <?php if ($r['title']): ?><h4><?= esc($r['title']) ?></h4><?php endif ?>
        <p><?= nl2br(esc($r['body'])) ?></p>
      </div>
    <?php endforeach ?>
    <?php if (! $reviews): ?><div class="empty-sm"><?= icon('check-circle', 18) ?> Nothing to moderate.</div><?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
