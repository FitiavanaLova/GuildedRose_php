<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private function update(Item $item): Item
    {
        $gildedRose = new GildedRose([$item]);
        $gildedRose->updateQuality();

        return $item;
    }

    public function testFoo(): void
    {
        $item = $this->update(new Item('foo', 0, 0));

        $this->assertSame('foo', $item->name);
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testNormalItemLosesOneQualityBeforeSellDate(): void
    {
        $item = $this->update(new Item('+5 Dexterity Vest', 10, 20));

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(19, $item->quality);
    }

    public function testNormalItemLosesTwoQualityAfterSellDate(): void
    {
        $item = $this->update(new Item('+5 Dexterity Vest', 0, 20));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testNormalItemQualityNeverBecomesNegative(): void
    {
        $item = $this->update(new Item('+5 Dexterity Vest', 5, 1));

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(0, $item->quality);

        $item = $this->update(new Item('+5 Dexterity Vest', 0, 1));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testAgedBrieGainsOneQualityBeforeSellDate(): void
    {
        $item = $this->update(new Item('Aged Brie', 2, 0));

        $this->assertSame(1, $item->sellIn);
        $this->assertSame(1, $item->quality);
    }

    public function testAgedBrieGainsTwoQualityAfterSellDate(): void
    {
        $item = $this->update(new Item('Aged Brie', 0, 0));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(2, $item->quality);
    }

    public function testAgedBrieQualityNeverExceedsFifty(): void
    {
        $item = $this->update(new Item('Aged Brie', 5, 50));

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(50, $item->quality);

        $item = $this->update(new Item('Aged Brie', 0, 49));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(50, $item->quality);
    }

    public function testSulfurasNeverChanges(): void
    {
        $item = $this->update(new Item('Sulfuras, Hand of Ragnaros', 10, 80));

        $this->assertSame(10, $item->sellIn);
        $this->assertSame(80, $item->quality);

        $item = $this->update(new Item('Sulfuras, Hand of Ragnaros', -1, 80));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public function testBackstagePassGainsOneQualityWhenMoreThanTenDaysRemain(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20));

        $this->assertSame(14, $item->sellIn);
        $this->assertSame(21, $item->quality);
    }

    public function testBackstagePassGainsTwoQualityWhenTenDaysOrLessRemain(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20));

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(22, $item->quality);

        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 6, 20));

        $this->assertSame(5, $item->sellIn);
        $this->assertSame(22, $item->quality);
    }

    public function testBackstagePassGainsThreeQualityWhenFiveDaysOrLessRemain(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20));

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(23, $item->quality);

        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 1, 20));

        $this->assertSame(0, $item->sellIn);
        $this->assertSame(23, $item->quality);
    }

    public function testBackstagePassLosesAllQualityAfterConcert(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testBackstagePassQualityNeverExceedsFifty(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49));

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(50, $item->quality);

        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49));

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(50, $item->quality);
    }
}