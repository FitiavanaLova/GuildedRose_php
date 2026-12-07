<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class ItemUpdaterRegistry
{
    /**
     * @var ItemUpdater[]
     */
    private array $updaters;

    /**
     * @param ItemUpdater[] $updaters
     */
    public function __construct(array $updaters)
    {
        $this->updaters = $updaters;
    }

    public static function withDefaults(): self
    {
        return new self([
            new SulfurasUpdater(),
            new AgedBrieUpdater(),
            new BackstagePassUpdater(),
            new ConjuredItemUpdater(),
            new NormalItemUpdater(),
        ]);
    }

    public function update(Item $item): void
    {
        foreach ($this->updaters as $updater) {
            if ($updater->supports($item)) {
                $updater->update($item);

                return;
            }
        }
    }
}