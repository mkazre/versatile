<?php

namespace App\Libraries;

use App\Models\WishlistModel;

/** Wishlist: DB-backed for customers, session-backed for guests (merged on login). */
class Wishlist
{
    public function ids(): array
    {
        if ($uid = Auth::id()) {
            return array_map('intval', array_column(model(WishlistModel::class)->where('user_id', $uid)->findAll(), 'product_id'));
        }
        return session()->get('wishlist') ?? [];
    }

    public function has(int $productId): bool
    {
        return in_array($productId, $this->ids(), true);
    }

    /** Toggle and return the new state (true = saved). */
    public function toggle(int $productId): bool
    {
        if ($uid = Auth::id()) {
            $m = model(WishlistModel::class);
            $row = $m->where('user_id', $uid)->where('product_id', $productId)->first();
            if ($row) {
                $m->delete($row['id']);
                return false;
            }
            $m->insert(['user_id' => $uid, 'product_id' => $productId, 'created_at' => now_dt()]);
            return true;
        }
        $ids = session()->get('wishlist') ?? [];
        if (in_array($productId, $ids, true)) {
            session()->set('wishlist', array_values(array_diff($ids, [$productId])));
            return false;
        }
        $ids[] = $productId;
        session()->set('wishlist', $ids);
        return true;
    }

    public function mergeGuest(int $userId): void
    {
        $m = model(WishlistModel::class);
        foreach (session()->get('wishlist') ?? [] as $pid) {
            if (! $m->where('user_id', $userId)->where('product_id', $pid)->first()) {
                $m->insert(['user_id' => $userId, 'product_id' => $pid, 'created_at' => now_dt()]);
            }
        }
        session()->remove('wishlist');
    }
}
