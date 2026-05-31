<?php

declare(strict_types=1);

namespace App\Tests;

use App\Money;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Money::class)]
final class MoneyTest extends TestCase
{
    public function testConstructorNormalizesCurrencyToUppercase(): void
    {
        $money = new Money(1000, 'usd');

        self::assertSame('USD', $money->currency);
        self::assertSame(1000, $money->amount);
    }

    public function testOfFactoryCreatesInstance(): void
    {
        $money = Money::of(500, 'EUR');

        self::assertSame(500, $money->amount);
        self::assertSame('EUR', $money->currency);
    }

    #[DataProvider('invalidCurrencyProvider')]
    public function testConstructorRejectsInvalidCurrency(string $currency): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Money(100, $currency);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidCurrencyProvider(): iterable
    {
        yield 'empty' => [''];
        yield 'too short' => ['US'];
        yield 'too long' => ['USDD'];
        yield 'single char' => ['E'];
    }

    public function testAddSameCurrency(): void
    {
        $result = Money::of(100, 'USD')->add(Money::of(250, 'USD'));

        self::assertSame(350, $result->amount);
        self::assertSame('USD', $result->currency);
    }

    public function testSubtractSameCurrency(): void
    {
        $result = Money::of(500, 'USD')->subtract(Money::of(200, 'USD'));

        self::assertSame(300, $result->amount);
    }

    public function testSubtractCanGoNegative(): void
    {
        $result = Money::of(100, 'USD')->subtract(Money::of(300, 'USD'));

        self::assertSame(-200, $result->amount);
        self::assertTrue($result->isNegative());
    }

    #[DataProvider('multiplyProvider')]
    public function testMultiply(int $amount, int $factor, int $expected): void
    {
        self::assertSame($expected, Money::of($amount, 'USD')->multiply($factor)->amount);
    }

    /**
     * @return iterable<string, array{int, int, int}>
     */
    public static function multiplyProvider(): iterable
    {
        yield 'by zero' => [100, 0, 0];
        yield 'by one' => [100, 1, 100];
        yield 'by three' => [100, 3, 300];
        yield 'negative factor' => [100, -2, -200];
    }

    public function testAddDifferentCurrencyThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Currency mismatch');

        Money::of(100, 'USD')->add(Money::of(100, 'EUR'));
    }

    public function testSubtractDifferentCurrencyThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::of(100, 'USD')->subtract(Money::of(100, 'EUR'));
    }

    public function testIsZero(): void
    {
        self::assertTrue(Money::of(0, 'USD')->isZero());
        self::assertFalse(Money::of(1, 'USD')->isZero());
    }

    public function testIsPositive(): void
    {
        self::assertTrue(Money::of(1, 'USD')->isPositive());
        self::assertFalse(Money::of(0, 'USD')->isPositive());
        self::assertFalse(Money::of(-1, 'USD')->isPositive());
    }

    public function testEqualsTrueForSameValueAndCurrency(): void
    {
        self::assertTrue(Money::of(100, 'USD')->equals(Money::of(100, 'usd')));
    }

    public function testEqualsFalseForDifferentAmount(): void
    {
        self::assertFalse(Money::of(100, 'USD')->equals(Money::of(101, 'USD')));
    }

    public function testEqualsFalseForDifferentCurrency(): void
    {
        self::assertFalse(Money::of(100, 'USD')->equals(Money::of(100, 'EUR')));
    }

    #[DataProvider('compareProvider')]
    public function testCompareTo(int $a, int $b, int $expected): void
    {
        self::assertSame($expected, Money::of($a, 'USD')->compareTo(Money::of($b, 'USD')));
    }

    /**
     * @return iterable<string, array{int, int, int}>
     */
    public static function compareProvider(): iterable
    {
        yield 'less than' => [100, 200, -1];
        yield 'equal' => [100, 100, 0];
        yield 'greater than' => [200, 100, 1];
    }

    public function testCompareToDifferentCurrencyThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::of(100, 'USD')->compareTo(Money::of(100, 'EUR'));
    }

    #[DataProvider('formatProvider')]
    public function testFormat(int $amount, string $currency, string $expected): void
    {
        self::assertSame($expected, Money::of($amount, $currency)->format());
    }

    /**
     * @return iterable<string, array{int, string, string}>
     */
    public static function formatProvider(): iterable
    {
        yield 'whole' => [1000, 'USD', '10.00 USD'];
        yield 'with cents' => [1099, 'EUR', '10.99 EUR'];
        yield 'zero' => [0, 'GBP', '0.00 GBP'];
        yield 'negative' => [-550, 'USD', '-5.50 USD'];
    }

    public function testImmutabilityOfAdd(): void
    {
        $original = Money::of(100, 'USD');
        $original->add(Money::of(50, 'USD'));

        self::assertSame(100, $original->amount);
    }
}
