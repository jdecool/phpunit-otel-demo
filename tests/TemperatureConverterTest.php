<?php

declare(strict_types=1);

namespace App\Tests;

use App\TemperatureConverter;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(TemperatureConverter::class)]
final class TemperatureConverterTest extends TestCase
{
    private TemperatureConverter $converter;

    protected function setUp(): void
    {
        $this->converter = new TemperatureConverter();
    }

    #[DataProvider('celsiusToFahrenheitProvider')]
    public function testCelsiusToFahrenheit(float $celsius, float $expected): void
    {
        self::assertEqualsWithDelta($expected, $this->converter->celsiusToFahrenheit($celsius), 0.001);
    }

    /**
     * @return iterable<string, array{float, float}>
     */
    public static function celsiusToFahrenheitProvider(): iterable
    {
        yield 'freezing' => [0.0, 32.0];
        yield 'boiling' => [100.0, 212.0];
        yield 'body temp' => [37.0, 98.6];
        yield 'negative' => [-40.0, -40.0];
    }

    #[DataProvider('fahrenheitToCelsiusProvider')]
    public function testFahrenheitToCelsius(float $fahrenheit, float $expected): void
    {
        self::assertEqualsWithDelta($expected, $this->converter->fahrenheitToCelsius($fahrenheit), 0.001);
    }

    /**
     * @return iterable<string, array{float, float}>
     */
    public static function fahrenheitToCelsiusProvider(): iterable
    {
        yield 'freezing' => [32.0, 0.0];
        yield 'boiling' => [212.0, 100.0];
        yield 'common point' => [-40.0, -40.0];
    }

    #[DataProvider('celsiusToKelvinProvider')]
    public function testCelsiusToKelvin(float $celsius, float $expected): void
    {
        self::assertEqualsWithDelta($expected, $this->converter->celsiusToKelvin($celsius), 0.001);
    }

    /**
     * @return iterable<string, array{float, float}>
     */
    public static function celsiusToKelvinProvider(): iterable
    {
        yield 'freezing' => [0.0, 273.15];
        yield 'absolute zero' => [-273.15, 0.0];
        yield 'boiling' => [100.0, 373.15];
    }

    public function testKelvinToCelsius(): void
    {
        self::assertEqualsWithDelta(0.0, $this->converter->kelvinToCelsius(273.15), 0.001);
    }

    public function testCelsiusBelowAbsoluteZeroThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->converter->celsiusToFahrenheit(-300.0);
    }

    public function testNegativeKelvinThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->converter->kelvinToCelsius(-1.0);
    }

    public function testRoundTripCelsiusFahrenheit(): void
    {
        $original = 23.5;
        $roundTrip = $this->converter->fahrenheitToCelsius(
            $this->converter->celsiusToFahrenheit($original)
        );

        self::assertEqualsWithDelta($original, $roundTrip, 0.001);
    }
}
