<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const MAX_QUALITY = 50;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($item->name === self::SULFURAS) {
            return;
        }

        if ($item->name === self::AGED_BRIE) {
            $this->updateAgedBrie($item);

            return;
        }

        if ($item->name === self::BACKSTAGE_PASS) {
            $this->updateBackstagePass($item);

            return;
        }

        $this->updateNormalItem($item);
    }

    private function updateNormalItem(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->advanceSellIn($item);

        if ($item->sellIn < 0) {
            $this->decreaseQuality($item);
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        $this->increaseQuality($item);
        $this->advanceSellIn($item);

        if ($item->sellIn < 0) {
            $this->increaseQuality($item);
        }
    }

    private function updateBackstagePass(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < 11) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn < 6) {
            $this->increaseQuality($item);
        }

        $this->advanceSellIn($item);

        if ($item->sellIn < 0) {
            $item->quality = 0;
        }
    }

    private function advanceSellIn(Item $item): void
    {
        $item->sellIn--;
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > 0) {
            $item->quality--;
        }
    }
}