<h2 style="color:#B45309;margin:0 0 8px">Low stock alert</h2>
<p>These items have reached their low-stock threshold:</p>
<ul><?php foreach ($items as $i): ?><li><strong><?= esc($i['name']) ?></strong> <?= esc($i['label']) ?> — <?= (int) $i['stock'] ?> left</li><?php endforeach ?></ul>
<?= view('emails/_button', ['url' => site_url('admin/inventory'), 'label' => 'Manage inventory']) ?>
