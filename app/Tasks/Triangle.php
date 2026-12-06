<?php

declare(strict_types=1);

namespace App\Tasks;

final class Triangle
{
    public function __construct(private readonly float $a, private readonly float $b, private readonly float $c)
    {
        if (min($a, $b, $c) <= 0 || $a + $b <= $c || $b + $c <= $a || $c + $a <= $b) {
            throw new \InvalidArgumentException('Invalid triangle sides');
        }
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }

    public function area(): float
    {
        $s = $this->perimeter() / 2;

        return sqrt($s * ($s - $this->a) * ($s - $this->b) * ($s - $this->c));
    }
}
