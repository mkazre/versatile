<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;margin:16px 0">
<?php foreach ($items as $it): ?>
<tr><td style="padding:8px 0;border-bottom:1px solid #E2E8F0"><strong><?= esc($it['product_name'] ?? $it['name']) ?></strong><br><span style="color:#64748B"><?= esc($it['variant_label'] ?? $it['variant'] ?? '') ?> × <?= (int) $it['qty'] ?></span></td>
<td align="right" style="padding:8px 0;border-bottom:1px solid #E2E8F0"><?= money($it['line_total']) ?></td></tr>
<?php endforeach ?>
</table>
