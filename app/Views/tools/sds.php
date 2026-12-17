<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-md" style="padding-bottom:72px">
  <div class="page-head">
    <?= view('partials/crumbs', ['items' => ['SDS library' => null]]) ?>
    <h1>Safety Data Sheet library</h1>
    <p>Download Safety Data Sheets for your site's chemical register and OHS compliance file. Anything not yet online is emailed on request within one business day.</p>
  </div>
  <form method="get" class="input-group mb-3" style="max-width:480px">
    <input class="input" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Search by product name or SKU…" aria-label="Search SDS">
    <button class="btn btn-primary" type="submit"><?= icon('search', 16) ?></button>
  </form>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Product</th><th>Category</th><th>Code</th><th class="text-right">Document</th></tr></thead>
      <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><a href="<?= $p['url'] ?>"><strong><?= esc($p['name']) ?></strong></a></td>
          <td class="muted"><?= esc($p['category_name']) ?></td>
          <td class="muted"><?= esc($p['sku']) ?></td>
          <td class="text-right">
            <a class="btn <?= $p['sds_file_path'] ? 'btn-primary' : 'btn-soft' ?> btn-xs" href="<?= site_url('sds/' . $p['id']) ?>"><?= icon($p['sds_file_path'] ? 'download' : 'mail', 14) ?> <?= $p['sds_file_path'] ? 'Download PDF' : 'Request' ?></a>
          </td>
        </tr>
      <?php endforeach ?>
      <?php if (! $products): ?><tr><td colspan="4" class="text-center muted" style="padding:32px">No products match “<?= esc($q) ?>”.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
