<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('admin/quotes') ?>" class="link-arrow"><?= icon('chevron-left', 14) ?> All quotes</a>
<div class="two-col mt-2">
  <div>
    <div class="panel">
      <div class="panel-h"><h3>Requested items</h3><?= status_badge($q['status']) ?></div>
      <?php if ($items): ?>
        <table class="table">
          <thead><tr><th>Product</th><th>SKU</th><th class="text-right">Qty</th><th class="text-right">List unit</th><th class="text-right">Line</th></tr></thead>
          <tbody><?php foreach ($items as $it): ?><tr><td><strong><?= esc($it['name']) ?></strong><div class="xs muted"><?= esc($it['variant']) ?></div></td><td class="small muted"><?= esc($it['sku']) ?></td><td class="text-right"><?= (int) $it['qty'] ?></td><td class="text-right"><?= money($it['unit_price']) ?></td><td class="text-right"><?= money($it['line_total']) ?></td></tr><?php endforeach ?></tbody>
        </table>
        <div class="panel-b text-right">Indicative (after bulk discounts): <strong><?= money($q['subtotal']) ?></strong></div>
      <?php else: ?><div class="empty-sm">No cart items — see the customer's message.</div><?php endif ?>
    </div>
    <?php if ($q['message']): ?><div class="panel"><div class="panel-h"><h3>Customer message</h3></div><div class="panel-b"><?= nl2br(esc($q['message'])) ?></div></div><?php endif ?>
  </div>
  <div>
    <div class="panel"><div class="panel-h"><h3>Contact</h3></div><dl class="panel-b kv">
      <dt>Name</dt><dd><?= esc($q['name']) ?></dd><dt>Company</dt><dd><?= esc($q['company'] ?: '—') ?></dd>
      <dt>Email</dt><dd><a href="mailto:<?= esc($q['email'], 'attr') ?>"><?= esc($q['email']) ?></a></dd><dt>Phone</dt><dd><?= esc($q['phone']) ?></dd>
      <dt>Province</dt><dd><?= esc($q['province'] ?: '—') ?></dd><dt>Received</dt><dd><?= fmt_date($q['created_at'], 'j M Y H:i') ?></dd>
    </dl></div>
    <form class="panel" method="post" action="<?= site_url('admin/quotes/' . $q['id']) ?>">
      <?= csrf_field() ?>
      <div class="panel-h"><h3>Prepare quote</h3></div>
      <div class="panel-b">
        <div class="field"><label>Quoted total (R, incl. VAT)</label><input class="input" type="number" step="0.01" name="quoted_total" value="<?= esc((string) $q['quoted_total'], 'attr') ?>" placeholder="<?= esc((string) $q['subtotal'], 'attr') ?>"></div>
        <div class="field"><label>Valid until</label><input class="input" type="date" name="valid_until" value="<?= $q['valid_until'] ? date('Y-m-d', strtotime($q['valid_until'])) : '' ?>"></div>
        <div class="field"><label>Notes to customer</label><textarea class="textarea" name="admin_notes" rows="4" placeholder="Delivery schedule, payment terms, account pricing…"><?= esc($q['admin_notes'] ?? '') ?></textarea></div>
        <div class="field"><label>Status</label><select class="select" name="status"><?php foreach (['new', 'sent', 'accepted', 'declined'] as $s): ?><option <?= $q['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select></div>
        <div class="flex"><button class="btn btn-soft" type="submit">Save</button><button class="btn btn-primary" type="submit" name="send" value="1"><?= icon('mail', 15) ?> Save &amp; email quote</button></div>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
