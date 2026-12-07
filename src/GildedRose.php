<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaterRegistry;

final class GildedRose
{
    private ItemUpdaterRegistry $updaters;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items,
        ?ItemUpdaterRegistry $updaters = null
    ) {
        $this->updaters = $updaters ?? ItemUpdaterRegistry::withDefaults();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaters->update($item);
        }
    }
}