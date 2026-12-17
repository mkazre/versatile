<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<form class="panel" method="post" action="<?= site_url('admin/shipping') ?>">
  <?= csrf_field() ?>
  <div class="panel-h"><h3>Courier rates by province</h3><span class="small muted">Leave “free over” blank for no free delivery in that province</span></div>
  <table class="table">
    <thead><tr><th>Province</th><th>Rate (R)</th><th>Free over (R)</th><th>ETA min days</th><th>ETA max days</th><th>Active</th></tr></thead>
    <tbody>
    <?php foreach ($zones as $z): $f = 'z[' . $z['id'] . ']'; ?>
      <tr><td><strong><?= esc($z['province']) ?></strong></td>
      <td><input class="input input-sm" type="number" step="0.01" min="0" name="<?= $f ?>[rate]" value="<?= (float) $z['rate'] ?>" style="width:110px"></td>
      <td><input class="input input-sm" type="number" step="1" min="0" name="<?= $f ?>[free_threshold]" value="<?= $z['free_threshold'] !== null ? (float) $z['free_threshold'] : '' ?>" placeholder="—" style="width:110px"></td>
      <td><input class="input input-sm" type="number" min="0" name="<?= $f ?>[eta_min_days]" value="<?= (int) $z['eta_min_days'] ?>" style="width:80px"></td>
      <td><input class="input input-sm" type="number" min="0" name="<?= $f ?>[eta_max_days]" value="<?= (int) $z['eta_max_days'] ?>" style="width:80px"></td>
      <td><input type="checkbox" name="<?= $f ?>[is_active]" value="1" <?= $z['is_active'] ? 'checked' : '' ?> style="width:18px;height:18px;accent-color:var(--brand)" aria-label="Active"></td></tr>
    <?php endforeach ?>
    </tbody>
  </table>
  <div class="panel-b flex" style="justify-content:flex-end"><button class="btn btn-primary" type="submit">Save zones</button></div>
</form>
<?= $this->endSection() ?>
