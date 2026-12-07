<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class ConjuredItemTest extends TestCase
{
    private function update(Item $item): Item
    {
        (new GildedRose([$item]))->updateQuality();

        return $item;
    }

    public function testConjuredItemDegradesTwiceAsFastBeforeSellDate(): void
    {
        $item = $this->update(new Item('Conjured Mana Cake', 10, 10));

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(8, $item->quality);
    }

    public function testConjuredItemDegradesTwiceAsFastAfterSellDate(): void
    {
        $item = $this->update(new Item('Conjured Mana Cake', 0, 10));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(6, $item->quality);
    }

    public function testConjuredItemQualityNeverBecomesNegative(): void
    {
        $item = $this->update(new Item('Conjured Mana Cake', 0, 3));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testConjuredItemIsDetectedByItsNamePrefix(): void
    {
        $item = $this->update(new Item('Conjured Leather Boots', 5, 10));

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(8, $item->quality);
    }
}