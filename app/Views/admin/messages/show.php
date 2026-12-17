<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('admin/messages') ?>" class="link-arrow"><?= icon('chevron-left', 14) ?> Inbox</a>
<div class="two-col mt-2">
  <div class="panel"><div class="panel-h"><h3><?= esc($m['topic'] ?: 'General enquiry') ?></h3><span class="small muted"><?= fmt_date($m['created_at'], 'j M Y, H:i') ?></span></div>
    <div class="panel-b" style="font-size:15px;line-height:1.7"><?= nl2br(esc($m['message'])) ?></div></div>
  <div>
    <div class="panel"><dl class="panel-b kv">
      <dt>Name</dt><dd><?= esc($m['name']) ?></dd><dt>Email</dt><dd><a href="mailto:<?= esc($m['email'], 'attr') ?>"><?= esc($m['email']) ?></a></dd>
      <dt>Phone</dt><dd><?= esc($m['phone'] ?: '—') ?></dd><dt>Company</dt><dd><?= esc($m['company'] ?: '—') ?></dd><dt>IP</dt><dd><?= esc($m['ip_address'] ?: '—') ?></dd>
    </dl></div>
    <div class="flex">
      <a class="btn btn-primary" href="mailto:<?= esc($m['email'], 'attr') ?>?subject=<?= rawurlencode('Re: ' . ($m['topic'] ?: 'Your enquiry')) ?>"><?= icon('mail', 15) ?> Reply by email</a>
      <form method="post" action="<?= site_url('admin/messages/' . $m['id'] . '/delete') ?>" data-confirm="Delete this message?"><?= csrf_field() ?><button class="btn btn-danger">Delete</button></form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
