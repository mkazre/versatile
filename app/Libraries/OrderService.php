<?php

namespace App\Libraries;

use App\Models\OrderHistoryModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use RuntimeException;

/** Order lifecycle: placement from cart, stock movements, status transitions, notifications. */
class OrderService
{
    /** Statuses that hold stock (anything else returns stock to inventory). */
    private const RELEASED = ['cancelled', 'refunded'];

    /**
     * Create an order from the current cart. $c = validated checkout fields.
     * @throws RuntimeException on stock or validation failure
     */
    public function placeFromCart(Cart $cart, array $c): array
    {
        $sum = $cart->summary(true, $c['ship_province'] ?? null, $c['delivery_method']);
        if (! $sum['lines']) {
            throw new RuntimeException('Your cart is empty.');
        }
        if ($sum['stock_issues']) {
            throw new RuntimeException('Some items are no longer available in the quantity requested: ' . implode('; ', $sum['stock_issues']));
        }
        if ($c['delivery_method'] === 'delivery' && ! $sum['shipping']['known']) {
            throw new RuntimeException('Please choose a delivery province.');
        }
        $min = (float) setting('min_order_amount', 0);
        if ($min > 0 && $sum['items_total'] < $min) {
            throw new RuntimeException('The minimum order value is ' . money($min) . '.');
        }

        $db = db_connect();
        $db->transException(true)->transStart();

        $status = match ($c['payment_method']) {
            'payfast', 'eft' => 'awaiting_payment',
            'account'        => 'processing',
            default          => 'pending',
        };

        $orders = model(OrderModel::class);
        $orderId = $orders->insert([
            'order_number'     => 'TMP-' . bin2hex(random_bytes(6)),
            'user_id'          => Auth::id(),
            'guest_token'      => bin2hex(random_bytes(24)),
            'status'           => $status,
            'payment_method'   => $c['payment_method'],
            'payment_status'   => 'unpaid',
            'email'            => strtolower($c['email']),
            'phone'            => $c['phone'],
            'first_name'       => $c['first_name'],
            'last_name'        => $c['last_name'],
            'company'          => $c['company'] ?? null,
            'vat_number'       => $c['vat_number'] ?? null,
            'po_number'        => $c['po_number'] ?? null,
            'ship_line1'       => $c['ship_line1'] ?? null,
            'ship_line2'       => $c['ship_line2'] ?? null,
            'ship_city'        => $c['ship_city'] ?? null,
            'ship_province'    => $c['ship_province'] ?? null,
            'ship_postal_code' => $c['ship_postal_code'] ?? null,
            'billing_address'  => $c['billing_address'] ?? null,
            'delivery_method'  => $c['delivery_method'],
            'subtotal'         => $sum['subtotal'],
            'volume_discount'  => $sum['volume_discount'],
            'discount_total'   => $sum['coupon_discount'],
            'shipping_total'   => $sum['shipping']['cost'],
            'vat_total'        => $sum['vat'],
            'grand_total'      => $sum['total'],
            'prices_incl_vat'  => $sum['prices_incl_vat'] ? 1 : 0,
            'coupon_code'      => $sum['coupon']['code'] ?? null,
            'customer_notes'   => $c['customer_notes'] ?? null,
            'ip_address'       => service('request')->getIPAddress(),
        ], true);

        $number = setting('order_prefix', 'VP') . '-' . str_pad((string) (10000 + $orderId), 6, '0', STR_PAD_LEFT);
        $orders->update($orderId, ['order_number' => $number]);

        $items = model(OrderItemModel::class);
        foreach ($sum['lines'] as $l) {
            $items->insert([
                'order_id'           => $orderId,
                'product_id'         => $l['product_id'],
                'variant_option_ids' => implode(',', $l['option_ids']),
                'product_name'       => $l['name'],
                'variant_label'      => $l['variant_label'],
                'sku'                => $l['sku'],
                'unit_price'         => $l['unit_price'],
                'qty'                => $l['qty'],
                'line_discount'      => $l['line_discount'],
                'line_total'         => $l['line_total'],
                'bundle_name'        => $l['bundle_name'],
                'discount_type'      => $l['discount_type'],
            ]);
            $this->moveStock((int) $l['product_id'], $l['option_ids'], -$l['qty']);
        }

        if ($sum['coupon']) {
            $db->table('coupons')->where('id', $sum['coupon']['id'])->set('used_count', 'used_count + 1', false)->update();
        }
        $this->history($orderId, $status, 'Order placed via ' . (payment_methods()[$c['payment_method']] ?? $c['payment_method']) . '.');

        $db->transComplete();

        $order = $orders->find($orderId);
        $cart->clear();
        $this->notifyPlaced($order);
        $this->checkLowStock($sum['lines']);
        return $order;
    }

    /** Adjust stock for a line (negative delta = sell). Untracked stock is ignored. */
    public function moveStock(int $productId, array $optionIds, int $delta): void
    {
        $db = db_connect();
        $catalog = new Catalog();
        $product = $catalog->find($productId, false);
        if (! $product) {
            return;
        }
        $price = $catalog->priceFor($product, $optionIds);
        if ($price['stock'] === null) {
            return;
        }
        if ($price['priced_option_id']) {
            $db->table('product_variant_options')->where('id', $price['priced_option_id'])
                ->set('stock_qty', 'stock_qty + ' . (int) $delta, false)->update();
        } else {
            $db->table('products')->where('id', $productId)->set('stock_qty', 'stock_qty + ' . (int) $delta, false)->update();
        }
        if ($delta > 0) {
            $this->notifyBackInStock($productId, $price['priced_option_id']);
        }
    }

    public function history(int $orderId, string $status, ?string $note = null, bool $customerVisible = false): void
    {
        model(OrderHistoryModel::class)->insert([
            'order_id' => $orderId, 'status' => $status, 'note' => $note,
            'is_customer_note' => $customerVisible ? 1 : 0, 'created_by' => Auth::id(), 'created_at' => now_dt(),
        ]);
    }

    /** Change status with stock release/re-reserve and customer email. */
    public function changeStatus(array $order, string $status, ?string $note = null, bool $notify = true): void
    {
        if (! array_key_exists($status, order_statuses()) || $status === $order['status']) {
            return;
        }
        $wasReleased = in_array($order['status'], self::RELEASED, true);
        $isReleased  = in_array($status, self::RELEASED, true);
        if ($wasReleased !== $isReleased) {
            foreach (model(OrderItemModel::class)->where('order_id', $order['id'])->findAll() as $it) {
                if ($it['product_id']) {
                    $opts = array_filter(array_map('intval', explode(',', (string) $it['variant_option_ids'])));
                    $this->moveStock((int) $it['product_id'], $opts, $isReleased ? (int) $it['qty'] : -(int) $it['qty']);
                }
            }
        }
        $upd = ['status' => $status];
        if ($status === 'refunded') {
            $upd['payment_status'] = 'refunded';
        }
        model(OrderModel::class)->update($order['id'], $upd);
        $this->history((int) $order['id'], $status, $note, $notify);
        log_activity('order.status', 'order', (int) $order['id'], $order['status'] . ' → ' . $status);

        if ($notify) {
            $order = model(OrderModel::class)->find($order['id']);
            Mailer::send($order['email'], 'Order ' . $order['order_number'] . ' update: ' . (order_statuses()[$status] ?? $status), 'order_status', [
                'order' => $order, 'note' => $note,
            ]);
        }
    }

    public function markPaid(array $order, string $gateway, ?string $reference, float $amount, $payload = null): void
    {
        if ($order['payment_status'] === 'paid') {
            return;
        }
        db_connect()->table('payments')->insert([
            'order_id' => $order['id'], 'gateway' => $gateway, 'reference' => $reference, 'amount' => $amount,
            'status' => 'complete', 'payload' => is_array($payload) ? json_encode($payload) : $payload, 'created_at' => now_dt(),
        ]);
        model(OrderModel::class)->update($order['id'], ['payment_status' => 'paid', 'paid_at' => now_dt()]);
        $this->history((int) $order['id'], 'paid', 'Payment of ' . money($amount) . ' received via ' . $gateway . ($reference ? ' (ref ' . $reference . ')' : '') . '.');
        if (in_array($order['status'], ['pending', 'awaiting_payment', 'on_hold'], true)) {
            $this->changeStatus(model(OrderModel::class)->find($order['id']), 'processing', 'Payment confirmed — your order is being prepared.');
        }
    }

    private function notifyPlaced(array $order): void
    {
        $items = model(OrderItemModel::class)->where('order_id', $order['id'])->findAll();
        Mailer::send($order['email'], 'Order confirmation ' . $order['order_number'], 'order_placed', ['order' => $order, 'items' => $items]);
        Mailer::admin('New order ' . $order['order_number'] . ' — ' . money($order['grand_total']), 'admin_new_order', ['order' => $order, 'items' => $items]);
    }

    private function checkLowStock(array $lines): void
    {
        $catalog = new Catalog();
        $low = [];
        foreach ($lines as $l) {
            $p = $catalog->find((int) $l['product_id'], false);
            if (! $p) {
                continue;
            }
            $price = $catalog->priceFor($p, $l['option_ids']);
            if ($price['stock'] !== null && $price['stock'] <= (int) $p['low_stock_threshold']) {
                $low[] = ['name' => $p['name'], 'label' => $price['label'], 'stock' => $price['stock'], 'id' => $p['id']];
            }
        }
        if ($low) {
            Mailer::admin('Low stock alert (' . count($low) . ' item' . (count($low) > 1 ? 's' : '') . ')', 'admin_low_stock', ['items' => $low]);
        }
    }

    private function notifyBackInStock(int $productId, ?int $optionId): void
    {
        $db = db_connect();
        $b  = $db->table('stock_notifications')->where('product_id', $productId)->where('notified_at', null);
        if ($optionId) {
            $b->groupStart()->where('variant_option_id', $optionId)->orWhere('variant_option_id', null)->groupEnd();
        }
        $rows = $b->get()->getResultArray();
        if (! $rows) {
            return;
        }
        $product = (new Catalog())->find($productId);
        if (! $product) {
            return;
        }
        foreach ($rows as $r) {
            Mailer::send($r['email'], $product['name'] . ' is back in stock', 'back_in_stock', ['product' => $product]);
            $db->table('stock_notifications')->where('id', $r['id'])->update(['notified_at' => now_dt()]);
        }
    }
}
