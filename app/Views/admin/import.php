<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="two-col">
  <form class="panel" method="post" action="<?= site_url('admin/import') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="panel-h"><h3><?= icon('upload', 16) ?> Import a WooCommerce product export</h3></div>
    <div class="panel-b">
      <p class="small muted">In WordPress: <em>Products › Export</em> (all columns, all product types). Simple and variable products are supported; variations become sizes / packs / fragrances. Products are matched by WooCommerce ID, then URL slug — re-importing updates prices and stock without breaking existing orders.</p>
      <div class="img-drop mb-2"><input type="file" name="csv" accept=".csv,text/csv" required></div>
      <div class="field"><label>Category for uncategorised products</label><select class="select" name="category_id"><option value="">Create “Uncategorised”</option><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option><?php endforeach ?></select></div>
      <label class="switch">Update products that already exist <input type="checkbox" name="update_existing" value="1" checked></label>
      <button class="btn btn-primary mt-2" type="submit"><?= icon('upload', 15) ?> Run import</button>
    </div>
  </form>
  <div class="panel"><div class="panel-h"><h3>Last import</h3></div><div class="panel-b">
    <?php if (! $report): ?><div class="empty-sm">No import run yet in this session.</div>
    <?php else: ?>
      <dl class="kv"><dt>Created</dt><dd><?= (int) $report['created'] ?> products</dd><dt>Updated</dt><dd><?= (int) $report['updated'] ?> products</dd><dt>Variants</dt><dd><?= (int) $report['variants'] ?></dd></dl>
      <?php foreach ($report['errors'] as $e): ?><div class="alert alert-error mt-2"><?= icon('alert', 16) ?><div><?= esc($e) ?></div></div><?php endforeach ?>
      <?php if ($report['skipped']): ?><h4 class="mt-2">Skipped (<?= count($report['skipped']) ?>)</h4><ul class="small muted"><?php foreach (array_slice($report['skipped'], 0, 50) as $s): ?><li><?= esc($s) ?></li><?php endforeach ?></ul><?php endif ?>
    <?php endif ?>
  </div></div>
</div>
<?= $this->endSection() ?>
