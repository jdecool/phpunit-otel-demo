<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

/**
 * Converts temperatures between Celsius, Fahrenheit and Kelvin.
 */
final class TemperatureConverter
{
    private const ABSOLUTE_ZERO_C = -273.15;

    public function celsiusToFahrenheit(float $celsius): float
    {
        $this->assertAboveAbsoluteZero($celsius);

        return $celsius * 9 / 5 + 32;
    }

    public function fahrenheitToCelsius(float $fahrenheit): float
    {
        $celsius = ($fahrenheit - 32) * 5 / 9;
        $this->assertAboveAbsoluteZero($celsius);

        return $celsius;
    }

    public function celsiusToKelvin(float $celsius): float
    {
        $this->assertAboveAbsoluteZero($celsius);

        return $celsius - self::ABSOLUTE_ZERO_C;
    }

    public function kelvinToCelsius(float $kelvin): float
    {
        if ($kelvin < 0) {
            throw new InvalidArgumentException('Kelvin cannot be negative.');
        }

        return $kelvin + self::ABSOLUTE_ZERO_C;
    }

    private function assertAboveAbsoluteZero(float $celsius): void
    {
        if ($celsius < self::ABSOLUTE_ZERO_C) {
            throw new InvalidArgumentException('Temperature below absolute zero is impossible.');
        }
    }
}
