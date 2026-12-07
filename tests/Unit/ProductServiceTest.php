<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\ProductService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ProductServiceTest extends TestCase
{
    public function test_calculates_discounted_price(): void
    {
        $service = new ProductService;

        $this->assertSame(
            850.0,
            $service->calculateDiscountedPrice(1000.0, 15.0)
        );
    }

    public function test_invalid_discount_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new ProductService)->calculateDiscountedPrice(500.0, 120.0);
    }

    public function test_discount_boundaries(): void
    {
        $service = new ProductService;

        $this->assertSame(500.0, $service->calculateDiscountedPrice(500.0, 0));
        $this->assertSame(0.0, $service->calculateDiscountedPrice(500.0, 100));
    }
}
