<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class ConjuredItemUpdater implements ItemUpdater
{
    private const NAME_PREFIX = 'Conjured ';

    public function supports(Item $item): bool
    {
        return str_starts_with($item->name, self::NAME_PREFIX);
    }

    public function update(Item $item): void
    {
        Quality::decreaseBy($item, 2);
        $item->sellIn--;

        if ($item->sellIn < 0) {
            Quality::decreaseBy($item, 2);
        }
    }
}