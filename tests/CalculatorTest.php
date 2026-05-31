<?php

declare(strict_types=1);

namespace App\Tests;

use App\Calculator;
use DivisionByZeroError;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Calculator::class)]
final class CalculatorTest extends TestCase
{
    private Calculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    #[DataProvider('addProvider')]
    public function testAdd(float $a, float $b, float $expected): void
    {
        self::assertSame($expected, $this->calculator->add($a, $b));
    }

    /**
     * @return iterable<string, array{float, float, float}>
     */
    public static function addProvider(): iterable
    {
        yield 'positives' => [2.0, 3.0, 5.0];
        yield 'with zero' => [5.0, 0.0, 5.0];
        yield 'negatives' => [-2.0, -3.0, -5.0];
        yield 'mixed' => [-2.0, 5.0, 3.0];
        yield 'decimals' => [0.1, 0.2, 0.30000000000000004];
    }

    #[DataProvider('subtractProvider')]
    public function testSubtract(float $a, float $b, float $expected): void
    {
        self::assertSame($expected, $this->calculator->subtract($a, $b));
    }

    /**
     * @return iterable<string, array{float, float, float}>
     */
    public static function subtractProvider(): iterable
    {
        yield 'positives' => [5.0, 3.0, 2.0];
        yield 'to negative' => [3.0, 5.0, -2.0];
        yield 'with zero' => [5.0, 0.0, 5.0];
    }

    #[DataProvider('multiplyProvider')]
    public function testMultiply(float $a, float $b, float $expected): void
    {
        self::assertSame($expected, $this->calculator->multiply($a, $b));
    }

    /**
     * @return iterable<string, array{float, float, float}>
     */
    public static function multiplyProvider(): iterable
    {
        yield 'positives' => [4.0, 3.0, 12.0];
        yield 'by zero' => [4.0, 0.0, 0.0];
        yield 'negatives' => [-4.0, -3.0, 12.0];
        yield 'mixed sign' => [-4.0, 3.0, -12.0];
    }

    public function testDivide(): void
    {
        self::assertSame(2.5, $this->calculator->divide(5.0, 2.0));
    }

    public function testDivideByZeroThrows(): void
    {
        $this->expectException(DivisionByZeroError::class);

        $this->calculator->divide(5.0, 0.0);
    }

    #[DataProvider('powerProvider')]
    public function testPower(float $base, int $exponent, float $expected): void
    {
        self::assertSame($expected, $this->calculator->power($base, $exponent));
    }

    /**
     * @return iterable<string, array{float, int, float}>
     */
    public static function powerProvider(): iterable
    {
        yield 'square' => [3.0, 2, 9.0];
        yield 'cube' => [2.0, 3, 8.0];
        yield 'zero exponent' => [5.0, 0, 1.0];
        yield 'one exponent' => [5.0, 1, 5.0];
    }

    #[DataProvider('factorialProvider')]
    public function testFactorial(int $n, int $expected): void
    {
        self::assertSame($expected, $this->calculator->factorial($n));
    }

    /**
     * @return iterable<string, array{int, int}>
     */
    public static function factorialProvider(): iterable
    {
        yield '0! = 1' => [0, 1];
        yield '1! = 1' => [1, 1];
        yield '5! = 120' => [5, 120];
        yield '10! = 3628800' => [10, 3628800];
    }

    public function testFactorialNegativeThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->factorial(-1);
    }

    #[DataProvider('primeProvider')]
    public function testIsPrime(int $n, bool $expected): void
    {
        self::assertSame($expected, $this->calculator->isPrime($n));
    }

    /**
     * @return iterable<string, array{int, bool}>
     */
    public static function primeProvider(): iterable
    {
        yield 'negative' => [-7, false];
        yield 'zero' => [0, false];
        yield 'one' => [1, false];
        yield 'two' => [2, true];
        yield 'three' => [3, true];
        yield 'four' => [4, false];
        yield 'seventeen' => [17, true];
        yield 'twenty-five' => [25, false];
        yield 'ninety-seven' => [97, true];
    }

    #[DataProvider('gcdProvider')]
    public function testGcd(int $a, int $b, int $expected): void
    {
        self::assertSame($expected, $this->calculator->gcd($a, $b));
    }

    /**
     * @return iterable<string, array{int, int, int}>
     */
    public static function gcdProvider(): iterable
    {
        yield 'coprime' => [13, 7, 1];
        yield 'common factor' => [12, 18, 6];
        yield 'with zero' => [5, 0, 5];
        yield 'negatives' => [-12, 18, 6];
    }

    #[DataProvider('lcmProvider')]
    public function testLcm(int $a, int $b, int $expected): void
    {
        self::assertSame($expected, $this->calculator->lcm($a, $b));
    }

    /**
     * @return iterable<string, array{int, int, int}>
     */
    public static function lcmProvider(): iterable
    {
        yield 'simple' => [4, 6, 12];
        yield 'coprime' => [3, 7, 21];
        yield 'with zero' => [5, 0, 0];
    }

    #[DataProvider('fibonacciProvider')]
    public function testFibonacci(int $n, int $expected): void
    {
        self::assertSame($expected, $this->calculator->fibonacci($n));
    }

    /**
     * @return iterable<string, array{int, int}>
     */
    public static function fibonacciProvider(): iterable
    {
        yield 'F(0)' => [0, 0];
        yield 'F(1)' => [1, 1];
        yield 'F(2)' => [2, 1];
        yield 'F(7)' => [7, 13];
        yield 'F(10)' => [10, 55];
    }

    public function testFibonacciNegativeThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->fibonacci(-5);
    }
}
