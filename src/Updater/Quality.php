<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class Quality
{
    private const MIN = 0;

    private const MAX = 50;

    private function __construct()
    {
    }

    public static function increase(Item $item): void
    {
        if ($item->quality < self::MAX) {
            $item->quality++;
        }
    }

    public static function decrease(Item $item): void
    {
        self::decreaseBy($item, 1);
    }

    public static function decreaseBy(Item $item, int $amount): void
    {
        if ($item->quality > self::MIN) {
            $item->quality = max(self::MIN, $item->quality - $amount);
        }
    }
}