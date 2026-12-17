<?php

namespace App\Libraries;

/**
 * Facility Kit Builder — recommends a monthly starter kit per facility type and
 * headcount. Recipes reference product slugs + preferred size so they survive
 * price changes. Quantities are a planning guide (units per 25 people / month).
 */
class KitBuilder
{
    public static function facilities(): array
    {
        return [
            'office' => [
                'name' => 'Office & corporate', 'icon' => 'building',
                'blurb' => 'Desks, kitchenettes, washrooms and common areas.',
                'items' => [
                    ['versatile-all-purpose-cleaner', '5L', 1.0],
                    ['dish-washing-liquid-regular', '5L', 0.5],
                    ['pine-gel', '5L', 0.5],
                    ['versatile-bleach', '5L', 0.5],
                ],
            ],
            'restaurant' => [
                'name' => 'Restaurant & commercial kitchen', 'icon' => 'utensils',
                'blurb' => 'High grease loads, constant dishwashing, food-contact areas.',
                'items' => [
                    ['degreaser-regular', '20L', 0.5],
                    ['dish-washing-liquid-regular', '20L', 0.75],
                    ['general-purpose-cleaner', '5L', 1.0],
                    ['versatile-bleach', '5L', 1.0],
                    ['pine-gel', '5L', 0.5],
                ],
            ],
            'hospitality' => [
                'name' => 'Hotel, lodge & guesthouse', 'icon' => 'home',
                'blurb' => 'Rooms, bathrooms, laundry and guest amenities.',
                'items' => [
                    ['versatile-multi-purpose-cleaner', '5L', 1.0],
                    ['hair-shampoo', '5L', 1.0],
                    ['pine-gel', '5L', 1.0],
                    ['versatile-bleach', '5L', 1.0],
                    ['dish-washing-liquid-regular', '5L', 0.5],
                ],
            ],
            'gym' => [
                'name' => 'Gym, spa & salon', 'icon' => 'activity',
                'blurb' => 'Showers, change rooms, equipment and high-touch surfaces.',
                'items' => [
                    ['hair-shampoo', '20L', 0.5],
                    ['versatile-all-purpose-cleaner', '5L', 1.0],
                    ['pine-gel', '5L', 1.0],
                    ['versatile-bleach', '5L', 0.5],
                ],
            ],
            'workshop' => [
                'name' => 'Workshop & industrial', 'icon' => 'wrench',
                'blurb' => 'Machinery, plant floors, oil and heavy soiling.',
                'items' => [
                    ['degreaser-regular', '25L', 0.75],
                    ['general-purpose-cleaner', '20L', 0.5],
                    ['pine-gel', '5L', 0.5],
                ],
            ],
            'school' => [
                'name' => 'School, crèche & campus', 'icon' => 'users',
                'blurb' => 'Classrooms, ablutions and kitchens with heavy daily traffic.',
                'items' => [
                    ['versatile-multi-purpose-cleaner', '20L', 0.4],
                    ['pine-gel', '20L', 0.3],
                    ['versatile-bleach', '5L', 0.75],
                    ['dish-washing-liquid-regular', '5L', 0.5],
                ],
            ],
        ];
    }

    /** Build a kit: lines with product, chosen option ids, qty and price. */
    public static function build(string $facility, int $people): array
    {
        $def = self::facilities()[$facility] ?? null;
        if (! $def) {
            return [];
        }
        $people  = max(1, min(5000, $people));
        $catalog = new Catalog();
        $lines   = [];
        foreach ($def['items'] as [$slug, $size, $per25]) {
            $p = $catalog->findBySlug($slug);
            if (! $p) {
                continue;
            }
            $optIds = [];
            foreach ($p['variants'] as $v) {
                foreach ($v['options'] as $o) {
                    if (strcasecmp($o['label'], $size) === 0) {
                        $optIds[] = (int) $o['id'];
                    }
                }
            }
            $price = $catalog->priceFor($p, $optIds);
            $qty   = max(1, (int) ceil($per25 * $people / 25));
            $lines[] = [
                'product' => $p, 'option_ids' => $price['option_ids'], 'label' => $price['label'],
                'qty' => $qty, 'unit_price' => $price['unit_price'], 'line_total' => round($qty * $price['unit_price'], 2),
            ];
        }
        return $lines;
    }
}
