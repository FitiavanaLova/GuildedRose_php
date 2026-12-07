<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use GildedRose\Updater\ItemUpdater;
use GildedRose\Updater\ItemUpdaterRegistry;
use GildedRose\Updater\NormalItemUpdater;
use PHPUnit\Framework\TestCase;

class ItemUpdaterRegistryTest extends TestCase
{
    public function testACustomUpdaterCanBeInjectedWithoutChangingGildedRose(): void
    {
        $customUpdater = new class () implements ItemUpdater {
            public function supports(Item $item): bool
            {
                return $item->name === 'Mythril Sword';
            }

            public function update(Item $item): void
            {
                $item->quality = 100;
                $item->sellIn = 99;
            }
        };

        $items = [new Item('Mythril Sword', 5, 10)];
        $registry = new ItemUpdaterRegistry([$customUpdater, new NormalItemUpdater()]);

        (new GildedRose($items, $registry))->updateQuality();

        $this->assertSame(99, $items[0]->sellIn);
        $this->assertSame(100, $items[0]->quality);
    }
}