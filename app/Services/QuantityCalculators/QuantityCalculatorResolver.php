<?php

namespace App\Services\QuantityCalculators;

use InvalidArgumentException;

class QuantityCalculatorResolver
{
    private array $calculators;

    public function __construct()
    {
        $this->calculators = [
            'breakfast' => new MealsQuantityCalculator(1),
            'breakfast_dinner' => new MealsQuantityCalculator(2),
            'meals' => new MealsQuantityCalculator(3),
            'crib' => new ManualQuantityCalculator(),
            'cleaning' => new ManualQuantityCalculator(),
            'laundry' => new ManualQuantityCalculator(),
        ];
    }

    public function resolve(string $serviceCode): QuantityCalculator
    {
        if (!isset($this->calculators[$serviceCode])) {
            throw new InvalidArgumentException('Не найдена стратегия расчёта для услуги: '.$serviceCode);
        }

        $calculator = $this->calculators[$serviceCode];

        return $calculator;
    }
}
