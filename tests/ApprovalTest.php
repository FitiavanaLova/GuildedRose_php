<?php

declare(strict_types=1);

namespace Tests;

use ApprovalTests\Approvals;
use ApprovalTests\CombinationApprovals;
use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

/**
 * Golden master du comportement historique.
 *
 * Les articles "Conjured" sont volontairement exclus de cette référence :
 * leur comportement doit changer à l'étape 5. La référence approuvée ici ne
 * doit plus jamais être régénérée.
 */
class ApprovalTest extends TestCase
{
    /**
     * @return Item[]
     */
    private function legacyItems(): array
    {
        return [
            new Item('+5 Dexterity Vest', 10, 20),
            new Item('Aged Brie', 2, 0),
            new Item('Elixir of the Mongoose', 5, 7),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
            new Item('Sulfuras, Hand of Ragnaros', -1, 80),
            new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49),
        ];
    }

    public function testFoo(): void
    {
        $items = [new Item('foo', 0, 0)];
        $app = new GildedRose($items);
        $app->updateQuality();

        Approvals::verifyList($items);
    }

    public function testThirtyDays(): void
    {
        $items = $this->legacyItems();
        $app = new GildedRose($items);

        $output = 'OMGHAI!' . PHP_EOL;
        for ($day = 0; $day < 30; $day++) {
            $output .= "-------- day {$day} --------" . PHP_EOL;
            $output .= 'name, sellIn, quality' . PHP_EOL;
            foreach ($items as $item) {
                $output .= $item . PHP_EOL;
            }
            $output .= PHP_EOL;
            $app->updateQuality();
        }

        Approvals::verifyString($output);
    }

    public function testLegacyCombinations(): void
    {
        CombinationApprovals::verifyAllCombinations3(
            static function (string $name, int $sellIn, int $quality): string {
                $items = [new Item($name, $sellIn, $quality)];
                (new GildedRose($items))->updateQuality();

                return (string) $items[0];
            },
            [
                '+5 Dexterity Vest',
                'Aged Brie',
                'Elixir of the Mongoose',
                'Sulfuras, Hand of Ragnaros',
                'Backstage passes to a TAFKAL80ETC concert',
            ],
            [-2, -1, 0, 1, 2, 5, 6, 10, 11, 12],
            [0, 1, 2, 25, 49, 50, 80]
        );
    }
}