<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $catalog = new \App\Libraries\Catalog(); ?>
<div class="container account-layout">
  <?= view('account/_nav') ?>
  <div>
    <a href="<?= site_url('account/lists') ?>" class="link-arrow mb-2"><?= icon('chevron-left', 14) ?> All lists</a>
    <form action="<?= site_url('account/lists/' . $list['id'] . '/update') ?>" method="post" class="card mt-2">
      <?= csrf_field() ?>
      <div class="flex between flex-wrap mb-2">
        <input class="input" name="name" value="<?= esc($list['name'], 'attr') ?>" style="font:700 20px var(--font-display);color:var(--brand);max-width:420px" aria-label="List name">
        <span class="price"><?= money($total) ?></span>
      </div>
      <?php if (! $items): ?>
        <p class="muted">This list is empty — add products below.</p>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>Product</th><th>Option</th><th class="text-right">Unit</th><th>Qty</th><th class="text-right">Total</th></tr></thead>
          <tbody>
          <?php foreach ($items as $it): ?>
            <tr><td><a href="<?= $it['p']['url'] ?>"><strong><?= esc($it['p']['name']) ?></strong></a></td><td><?= esc($it['price']['label']) ?></td><td class="text-right"><?= money($it['price']['unit_price']) ?></td>
            <td><input class="input input-sm" type="number" min="0" max="999" name="qty[<?= $it['row']['id'] ?>]" value="<?= (int) $it['row']['qty'] ?>" style="width:80px" aria-label="Quantity"></td><td class="text-right"><?= money($it['line']) ?></td></tr>
          <?php endforeach ?>
          </tbody>
        </table>
        <p class="xs muted">Set quantity to 0 to remove a line. Prices shown are today's prices.</p>
      <?php endif ?>
      <div class="flex flex-wrap mt-2">
        <button class="btn btn-outline btn-sm" type="submit">Save changes</button>
        <button class="btn btn-primary btn-sm" type="submit" formaction="<?= site_url('account/lists/' . $list['id'] . '/to-cart') ?>"><?= icon('cart', 15) ?> Add all to cart</button>
        <button class="btn btn-danger btn-sm" type="submit" formaction="<?= site_url('account/lists/' . $list['id'] . '/delete') ?>" onclick="return confirm('Delete this list?')">Delete list</button>
      </div>
    </form>

    <form action="<?= site_url('account/lists/' . $list['id'] . '/add') ?>" method="post" class="card mt-3">
      <?= csrf_field() ?>
      <h3>Add a product</h3>
      <div class="form-row-3">
        <div class="field"><label>Product &amp; size</label>
          <select class="select" name="options[]" required onchange="this.form.product_id.value=this.selectedOptions[0].dataset.pid">
            <option value="">Choose…</option>
            <?php foreach ($all as $p): ?>
              <optgroup label="<?= esc($p['name'], 'attr') ?>">
                <?php foreach (($catalog->pricedType($p)['options'] ?? []) as $o): if ($o['price'] === null) continue; ?>
                  <option value="<?= $o['id'] ?>" data-pid="<?= $p['id'] ?>"><?= esc($p['name'] . ' — ' . $o['label'] . ' (' . money($o['sale_price'] ?? $o['price']) . ')') ?></option>
                <?php endforeach ?>
              </optgroup>
            <?php endforeach ?>
          </select>
          <input type="hidden" name="product_id" value="">
        </div>
        <div class="field"><label>Qty</label><input class="input" type="number" name="qty" min="1" value="1"></div>
        <div class="field"><label>&nbsp;</label><button class="btn btn-primary" type="submit">Add to list</button></div>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
