<h2 style="color:#1B4D3E;margin:0 0 8px">Website enquiry: <?= esc($c['topic'] ?? 'General') ?></h2>
<p><strong><?= esc($c['name']) ?></strong><?= ! empty($c['company']) ? ' · ' . esc($c['company']) : '' ?><br><?= esc($c['email']) ?><?= ! empty($c['phone']) ? ' · ' . esc($c['phone']) : '' ?></p>
<p style="background:#F4F9F1;border-radius:10px;padding:14px"><?= nl2br(esc($c['message'])) ?></p>
<?= view('emails/_button', ['url' => site_url('admin/messages'), 'label' => 'Open inbox']) ?>
