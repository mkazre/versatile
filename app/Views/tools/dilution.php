<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$catalog = new \App\Libraries\Catalog();
$data = [];
foreach ($products as $p) {
    $priced = $catalog->pricedType($p);
    $sizes = [];
    foreach (($priced['options'] ?? []) as $o) {
        $l = $o['litres'] !== null ? (float) $o['litres'] : \App\Libraries\Catalog::litresFromLabel($o['label']);
        if ($o['price'] !== null && $l) $sizes[] = ['id' => (int) $o['id'], 'label' => $o['label'], 'litres' => $l, 'price' => (float) ($o['sale_price'] ?? $o['price'])];
    }
    $data[] = ['id' => (int) $p['id'], 'name' => $p['name'], 'url' => $p['url'], 'min' => (int) $p['dilution_min'], 'max' => (int) $p['dilution_max'], 'sizes' => $sizes];
}
?>
<section class="page-hero">
  <div class="container" style="position:relative;z-index:1">
    <?= view('partials/crumbs', ['items' => ['Dilution calculator' => null]]) ?>
    <div class="eyebrow"><?= icon('calculator', 14) ?> Cost-per-litre calculator</div>
    <h1>Know exactly what a concentrate costs in use.</h1>
    <p>Shelf price is only half the story. See how many litres of ready-to-use solution each container makes, and your real cost per litre and per month.</p>
  </div>
</section>
<div class="container section">
  <?php if (! $data): ?>
    <div class="empty"><h3>No concentrates with dilution data yet</h3><p>Add dilution ratios to concentrate products in the admin panel.</p></div>
  <?php else: ?>
  <div class="checkout-layout" id="dc">
    <div class="card">
      <div class="field"><label for="dc-p">Product</label><select id="dc-p" class="select"></select></div>
      <div class="form-row">
        <div class="field"><label for="dc-s">Container size</label><select id="dc-s" class="select"></select></div>
        <div class="field"><label for="dc-r">Dilution ratio <strong id="dc-rv"></strong></label><input id="dc-r" type="range" style="accent-color:var(--brand);margin-top:12px"><span class="hint" id="dc-rh"></span></div>
      </div>
      <div class="form-row">
        <div class="field"><label for="dc-use">Solution used per day (litres)</label><input id="dc-use" class="input" type="number" min="0.5" step="0.5" value="20"></div>
        <div class="field"><label for="dc-days">Cleaning days per month</label><input id="dc-days" class="input" type="number" min="1" max="31" value="22"></div>
      </div>
      <div class="dil-out" style="grid-template-columns:repeat(2,1fr)">
        <div style="background:var(--accent-50)"><strong id="o-made" style="color:var(--brand)">—</strong><span class="muted">ready-to-use litres per container</span></div>
        <div style="background:var(--accent-50)"><strong id="o-cpl" style="color:var(--brand)">—</strong><span class="muted">cost per diluted litre</span></div>
        <div style="background:var(--accent-50)"><strong id="o-month" style="color:var(--brand)">—</strong><span class="muted">estimated monthly chemical cost</span></div>
        <div style="background:var(--accent-50)"><strong id="o-units" style="color:var(--brand)">—</strong><span class="muted">containers needed per month</span></div>
      </div>
    </div>
    <aside class="summary">
      <h3>Dosing guide</h3>
      <p class="small muted">Concentrate needed per fill at the selected ratio:</p>
      <div id="o-dose"></div>
      <a id="o-link" class="btn btn-primary btn-block mt-3" href="#">View product &amp; order</a>
      <p class="sum-note">Ratios are guides. Always follow the product label and SDS.</p>
    </aside>
  </div>
  <?php endif ?>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(function () {
  const D = <?= json_encode($data) ?>, sel = <?= (int) $selected ?>;
  const $ = (id) => document.getElementById(id); if (!$('dc')) return;
  const R = (n) => 'R' + n.toLocaleString('en-ZA', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  D.forEach((p) => $('dc-p').add(new Option(p.name, p.id, false, p.id === sel)));
  function product() { return D.find((p) => p.id == $('dc-p').value) || D[0]; }
  function loadSizes() {
    const p = product(); $('dc-s').innerHTML = '';
    p.sizes.forEach((s, i) => $('dc-s').add(new Option(s.label + ' — ' + R(s.price), i, false, i === p.sizes.length - 1)));
    $('dc-r').min = p.min; $('dc-r').max = p.max; $('dc-r').value = Math.round((p.min + p.max) / 2);
    $('dc-rh').textContent = `1:${p.min} heavy-duty · 1:${p.max} light routine`;
    $('o-link').href = p.url; calc();
  }
  function calc() {
    const p = product(), s = p.sizes[$('dc-s').value]; if (!s) return;
    const r = +$('dc-r').value, made = s.litres * (r + 1), cpl = s.price / made;
    const monthL = (+$('dc-use').value || 0) * (+$('dc-days').value || 0);
    $('dc-rv').textContent = '1:' + r;
    $('o-made').textContent = (made >= 100 ? Math.round(made).toLocaleString('en-ZA') : made.toFixed(1)) + ' L';
    $('o-cpl').textContent = 'R' + cpl.toFixed(2);
    $('o-month').textContent = R(monthL * cpl);
    $('o-units').textContent = monthL ? Math.max(1, Math.ceil(monthL / made)) + ' × ' + s.label : '—';
    $('o-dose').innerHTML = [['750ml spray bottle', 0.75], ['5L bucket', 5], ['10L bucket', 10], ['20L mop trolley', 20]]
      .map(([n, l]) => `<div class="sum-row"><span>${n}</span><strong>${Math.round(l * 1000 / (r + 1))} ml</strong></div>`).join('');
  }
  $('dc-p').addEventListener('change', loadSizes);
  ['dc-s', 'dc-r', 'dc-use', 'dc-days'].forEach((id) => $(id).addEventListener('input', calc));
  loadSizes();
})();
</script>
<?= $this->endSection() ?>
