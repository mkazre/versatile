<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container account-layout">
  <?= view('account/_nav') ?>
  <div>
    <div class="flex between flex-wrap"><h1 style="font-size:30px">Quotes</h1><a href="<?= site_url('quote') ?>" class="btn btn-primary btn-sm"><?= icon('plus', 15) ?> New quote request</a></div>
    <?php if (! $quotes): ?>
      <div class="empty card mt-2"><div class="ic"><?= icon('clipboard', 26) ?></div><h3>No quote requests yet</h3></div>
    <?php else: ?>
      <div class="table-wrap mt-2">
        <table class="table">
          <thead><tr><th>Quote</th><th>Date</th><th>Status</th><th class="text-right">Indicative</th><th class="text-right">Quoted</th><th>Valid until</th></tr></thead>
          <tbody>
          <?php foreach ($quotes as $q): ?>
            <tr><td><strong><?= esc($q['quote_number']) ?></strong></td><td><?= fmt_date($q['created_at']) ?></td><td><?= status_badge($q['status']) ?></td>
            <td class="text-right"><?= money($q['subtotal']) ?></td><td class="text-right"><?= $q['quoted_total'] !== null ? '<strong>' . money($q['quoted_total']) . '</strong>' : '—' ?></td><td><?= fmt_date($q['valid_until']) ?></td></tr>
          <?php endforeach ?>
          </tbody>
        </table>
      </div>
    <?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
