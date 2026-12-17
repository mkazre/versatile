<?php

namespace App\Libraries;

/** Session-scoped browsing helpers: recently viewed + product comparison. */
class Browsing
{
    public const COMPARE_MAX = 4;

    public static function recordView(int $productId): void
    {
        $ids = session()->get('recent') ?? [];
        $ids = array_values(array_diff($ids, [$productId]));
        array_unshift($ids, $productId);
        session()->set('recent', array_slice($ids, 0, 12));
    }

    public static function recent(?int $exclude = null, int $limit = 6): array
    {
        $ids = array_values(array_diff(session()->get('recent') ?? [], [$exclude]));
        return array_slice($ids, 0, $limit);
    }

    public static function compareIds(): array
    {
        return session()->get('compare') ?? [];
    }

    /** @return array{0: bool, 1: string} [isNowInCompare, message] */
    public static function toggleCompare(int $productId): array
    {
        $ids = self::compareIds();
        if (in_array($productId, $ids, true)) {
            session()->set('compare', array_values(array_diff($ids, [$productId])));
            return [false, 'Removed from comparison.'];
        }
        if (count($ids) >= self::COMPARE_MAX) {
            return [false, 'You can compare up to ' . self::COMPARE_MAX . ' products. Remove one first.'];
        }
        $ids[] = $productId;
        session()->set('compare', $ids);
        return [true, 'Added to comparison (' . count($ids) . '/' . self::COMPARE_MAX . ').'];
    }
}
