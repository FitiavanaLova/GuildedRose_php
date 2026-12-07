<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\AgedBrieUpdater;
use GildedRose\Updater\BackstagePassUpdater;
use GildedRose\Updater\ConjuredItemUpdater;
use GildedRose\Updater\ItemUpdater;
use GildedRose\Updater\NormalItemUpdater;
use GildedRose\Updater\SulfurasUpdater;

final class GildedRose
{
    /**
     * @var ItemUpdater[]
     */
    private array $updaters;

    /**
     * @param Item[] $items
     * @param ItemUpdater[]|null $updaters
     */
    public function __construct(
        private array $items,
        ?array $updaters = null
    ) {
        $this->updaters = $updaters ?? [
            new SulfurasUpdater(),
            new AgedBrieUpdater(),
            new BackstagePassUpdater(),
            new ConjuredItemUpdater(),
            new NormalItemUpdater(),
        ];
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        foreach ($this->updaters as $updater) {
            if ($updater->supports($item)) {
                $updater->update($item);

                return;
            }
        }
    }
}