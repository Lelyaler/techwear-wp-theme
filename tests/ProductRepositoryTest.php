<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use TechwearWp\Catalog\ProductRepository;

final class ProductRepositoryTest extends TestCase
{
    /** @return array<int, array<string, mixed>> */
    private function sampleItems(): array
    {
        return [
            [
                'id'          => 1,
                'name'        => 'X-1 Shadow Shell Jacket',
                'price'       => 289,
                'category'    => 'SHELL',
                'material'    => 'Cordura 500D',
                'description' => 'Waterproof storm shell',
                'specs'       => ['Waterproof 20,000mm', 'YKK Aquaguard'],
            ],
            [
                'id'          => 2,
                'name'        => 'C-3 Chest Harness Rig',
                'price'       => 145,
                'category'    => 'CORE',
                'material'    => 'Mil-Spec Nylon',
                'description' => 'Modular chest rig',
                'specs'       => ['Fidlock V-Buckle'],
            ],
            [
                'id'          => 3,
                'name'        => 'B-5 Modular Assault Pack',
                'price'       => 195,
                'category'    => 'CARGO',
                'material'    => 'X-Pac VX21',
                'description' => 'Urban cargo backpack',
                'specs'       => ['25L Volume'],
            ],
        ];
    }

    public function testFiltersByCategory(): void
    {
        $repo   = new ProductRepository();
        $result = $repo->filter($this->sampleItems(), 'SHELL');

        $this->assertCount(1, $result);
        $this->assertSame('X-1 Shadow Shell Jacket', $result[0]['name']);
    }

    public function testFiltersBySearchQueryAcrossSpecsAndMaterial(): void
    {
        $repo   = new ProductRepository();
        $result = $repo->filter($this->sampleItems(), 'ALL', 'Fidlock');

        $this->assertCount(1, $result);
        $this->assertSame(2, $result[0]['id']);
    }

    public function testSortsByPriceAscendingAndDescending(): void
    {
        $repo = new ProductRepository();

        $asc = $repo->filter($this->sampleItems(), 'ALL', '', 'price-asc');
        $this->assertSame([145, 195, 289], array_column($asc, 'price'));

        $desc = $repo->filter($this->sampleItems(), 'ALL', '', 'price-desc');
        $this->assertSame([289, 195, 145], array_column($desc, 'price'));
    }
}
