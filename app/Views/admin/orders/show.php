<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php $groups = [];
foreach ($items as $it) { $groups[$it['bundle_name'] ?? ''][] = $it; } ?>
<div class="flex between flex-wrap mb-2">
  <a href="<?= site_url('admin/orders') ?>" class="link-arrow"><?= icon('chevron-left', 14) ?> All orders</a>
  <div class="flex">
    <?= status_badge($o['status']) ?> <?= status_badge($o['payment_status']) ?>
    <a class="btn btn-soft btn-sm" target="_blank" href="<?= site_url('admin/orders/' . $o['id'] . '/invoice') ?>"><?= icon('printer', 14) ?> Invoice</a>
  </div>
</div>
<div class="two-col">
  <div>
    <div class="panel">
      <div class="panel-h"><h3>Items</h3><span class="small muted">Placed <?= fmt_date($o['created_at'], 'j M Y, H:i') ?> · IP <?= esc($o['ip_address']) ?></span></div>
      <table class="table">
        <thead><tr><th>Product</th><th>SKU</th><th class="text-right">Unit</th><th class="text-right">Qty</th><th class="text-right">Discount</th><th class="text-right">Total</th></tr></thead>
        <tbody>
        <?php foreach ($groups as $bundle => $rows): ?>
          <?php if ($bundle !== ''): ?><tr><td colspan="6" style="background:var(--accent-50)"><strong><?= icon('box', 14) ?> Bundle: <?= esc($bundle) ?></strong></td></tr><?php endif ?>
          <?php foreach ($rows as $it): ?>
            <tr><td><?= $it['product_id'] ? '<a href="' . site_url('admin/products/' . $it['product_id'] . '/edit') . '">' . esc($it['product_name']) . '</a>' : esc($it['product_name']) ?><div class="xs muted"><?= esc($it['variant_label']) ?></div></td>
            <td class="small muted"><?= esc($it['sku']) ?></td><td class="text-right"><?= money($it['unit_price']) ?></td><td class="text-right"><?= (int) $it['qty'] ?></td>
            <td class="text-right"><?= $it['line_discount'] > 0 ? '−' . money($it['line_discount']) . '<div class="xs muted">' . esc($it['discount_type'] ?? '') . '</div>' : '—' ?></td><td class="text-right"><strong><?= money($it['line_total']) ?></strong></td></tr>
          <?php endforeach ?>
        <?php endforeach ?>
        </tbody>
      </table>
      <div class="panel-b" style="max-width:360px;margin-left:auto">
        <div class="sum-row"><span>Subtotal</span><span><?= money($o['subtotal']) ?></span></div>
        <?php if ($o['volume_discount'] > 0): ?><div class="sum-row discount"><span>Bulk &amp; bundle discounts</span><span>−<?= money($o['volume_discount']) ?></span></div><?php endif ?>
        <?php if ($o['discount_total'] > 0): ?><div class="sum-row discount"><span>Coupon <?= esc($o['coupon_code']) ?></span><span>−<?= money($o['discount_total']) ?></span></div><?php endif ?>
        <div class="sum-row"><span>Shipping</span><span><?= money($o['shipping_total']) ?></span></div>
        <div class="sum-row"><span>VAT</span><span><?= money($o['vat_total']) ?></span></div>
        <div class="sum-row total"><span>Total</span><span><?= money($o['grand_total']) ?></span></div>
      </div>
    </div>

    <div class="panel">
      <div class="panel-h"><h3>Timeline &amp; notes</h3></div>
      <div class="panel-b">
        <form action="<?= site_url('admin/orders/' . $o['id'] . '/note') ?>" method="post" class="mb-3">
          <?= csrf_field() ?>
          <textarea class="textarea" name="note" rows="2" style="min-height:60px" placeholder="Add a note…" required></textarea>
          <div class="flex between mt-1"><label class="check mb-0"><input type="checkbox" name="customer" value="1"> Email this note to the customer</label><button class="btn btn-soft btn-sm" type="submit">Add note</button></div>
        </form>
        <?php foreach ($history as $h): ?>
          <div class="note-item <?= $h['is_customer_note'] ? 'cust' : '' ?>">
            <strong><?= esc(order_statuses()[$h['status']] ?? ucfirst($h['status'])) ?></strong><?= $h['is_customer_note'] ? ' <span class="badge badge-green">Customer notified</span>' : '' ?>
            <?php if ($h['note']): ?><div><?= nl2br(esc($h['note'])) ?></div><?php endif ?>
            <small><?= fmt_date($h['created_at'], 'j M Y, H:i') ?><?= $h['by_name'] ? ' · ' . esc($h['by_name']) : '' ?></small>
          </div>
        <?php endforeach ?>
      </div>
    </div>
  </div>

  <div>
    <form class="panel" action="<?= site_url('admin/orders/' . $o['id'] . '/status') ?>" method="post">
      <?= csrf_field() ?>
      <div class="panel-h"><h3>Update status</h3></div>
      <div class="panel-b">
        <select class="select mb-2" name="status"><?php foreach (order_statuses() as $k => $l): ?><option value="<?= $k ?>" <?= $o['status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select>
        <textarea class="textarea mb-1" name="note" rows="2" style="min-height:60px" placeholder="Message to customer (optional)"></textarea>
        <label class="check"><input type="checkbox" name="notify" value="1" checked> Email the customer</label>
        <button class="btn btn-primary btn-block" type="submit">Update</button>
        <p class="hint mt-1">Cancelling or refunding returns stock to inventory automatically.</p>
      </div>
    </form>

    <?php if ($o['payment_status'] !== 'paid'): ?>
      <form class="panel" action="<?= site_url('admin/orders/' . $o['id'] . '/paid') ?>" method="post" data-confirm="Record full payment of <?= money($o['grand_total']) ?>?">
        <?= csrf_field() ?>
        <div class="panel-h"><h3>Record payment</h3></div>
        <div class="panel-b"><input class="input mb-1" name="reference" placeholder="Bank / EFT reference"><button class="btn btn-accent btn-block" type="submit"><?= icon('check', 15) ?> Mark as paid (<?= money($o['grand_total']) ?>)</button></div>
      </form>
    <?php endif ?>

    <?php if ($o['delivery_method'] === 'delivery'): ?>
    <form class="panel" action="<?= site_url('admin/orders/' . $o['id'] . '/tracking') ?>" method="post">
      <?= csrf_field() ?>
      <div class="panel-h"><h3>Shipment</h3></div>
      <div class="panel-b">
        <input class="input mb-1" name="courier" value="<?= esc($o['courier'] ?? '', 'attr') ?>" placeholder="Courier (e.g. The Courier Guy)">
        <input class="input mb-1" name="tracking_number" value="<?= esc($o['tracking_number'] ?? '', 'attr') ?>" placeholder="Waybill number">
        <label class="check"><input type="checkbox" name="mark_shipped" value="1" <?= $o['status'] === 'shipped' ? '' : 'checked' ?>> Mark as shipped &amp; notify</label>
        <button class="btn btn-soft btn-block" type="submit">Save shipment</button>
      </div>
    </form>
    <?php endif ?>

    <div class="panel"><div class="panel-h"><h3>Customer</h3><?php if ($customer): ?><a class="link-arrow" href="<?= site_url('admin/customers/' . $customer['id']) ?>">Profile <?= icon('arrow-right', 13) ?></a><?php else: ?><span class="badge badge-grey">Guest</span><?php endif ?></div>
      <dl class="panel-b kv">
        <dt>Name</dt><dd><?= esc(trim($o['first_name'] . ' ' . $o['last_name'])) ?></dd>
        <dt>Email</dt><dd><a href="mailto:<?= esc($o['email'], 'attr') ?>"><?= esc($o['email']) ?></a></dd>
        <dt>Phone</dt><dd><?= esc($o['phone']) ?></dd>
        <?php if ($o['company']): ?><dt>Company</dt><dd><?= esc($o['company']) ?></dd><?php endif ?>
        <?php if ($o['vat_number']): ?><dt>VAT no</dt><dd><?= esc($o['vat_number']) ?></dd><?php endif ?>
        <?php if ($o['po_number']): ?><dt>PO</dt><dd><?= esc($o['po_number']) ?></dd><?php endif ?>
        <dt>Past orders</dt><dd><?= (int) $prevOrders ?></dd>
        <dt><?= $o['delivery_method'] === 'collect' ? 'Collection' : 'Ship to' ?></dt>
        <dd><?= $o['delivery_method'] === 'collect' ? 'Customer collects' : esc($o['ship_line1']) . ($o['ship_line2'] ? '<br>' . esc($o['ship_line2']) : '') . '<br>' . esc($o['ship_city'] . ', ' . $o['ship_province'] . ' ' . $o['ship_postal_code']) ?></dd>
        <dt>Payment</dt><dd><?= esc(payment_methods()[$o['payment_method']] ?? $o['payment_method']) ?></dd>
        <?php if ($o['customer_notes']): ?><dt>Notes</dt><dd><?= nl2br(esc($o['customer_notes'])) ?></dd><?php endif ?>
      </dl>
    </div>

    <?php if ($payments): ?>
      <div class="panel"><div class="panel-h"><h3>Payment log</h3></div><div class="panel-b">
        <?php foreach ($payments as $pm): ?><div class="note-item"><strong><?= esc($pm['gateway']) ?> · <?= money($pm['amount']) ?></strong> <?= status_badge($pm['status'] === 'complete' ? 'paid' : $pm['status']) ?><small><?= esc($pm['reference']) ?> · <?= fmt_date($pm['created_at'], 'j M Y H:i') ?></small></div><?php endforeach ?>
      </div></div>
    <?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
