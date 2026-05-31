<?php

declare(strict_types=1);

namespace App;

use DivisionByZeroError;
use InvalidArgumentException;

/**
 * Arithmetic and number-theory helpers.
 */
final class Calculator
{
    public function add(float $a, float $b): float
    {
        return $a + $b;
    }

    public function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public function divide(float $a, float $b): float
    {
        if ($b === 0.0) {
            throw new DivisionByZeroError('Division by zero is not allowed.');
        }

        return $a / $b;
    }

    public function power(float $base, int $exponent): float
    {
        return $base ** $exponent;
    }

    public function factorial(int $n): int
    {
        if ($n < 0) {
            throw new InvalidArgumentException('Factorial is undefined for negative numbers.');
        }

        $result = 1;
        for ($i = 2; $i <= $n; $i++) {
            $result *= $i;
        }

        return $result;
    }

    public function isPrime(int $n): bool
    {
        if ($n < 2) {
            return false;
        }
        if ($n < 4) {
            return true;
        }
        if ($n % 2 === 0) {
            return false;
        }

        for ($i = 3; $i * $i <= $n; $i += 2) {
            if ($n % $i === 0) {
                return false;
            }
        }

        return true;
    }

    public function gcd(int $a, int $b): int
    {
        $a = abs($a);
        $b = abs($b);

        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }

        return $a;
    }

    public function lcm(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }

        return abs($a * $b) / $this->gcd($a, $b);
    }

    public function fibonacci(int $n): int
    {
        if ($n < 0) {
            throw new InvalidArgumentException('Fibonacci is undefined for negative indices.');
        }

        $a = 0;
        $b = 1;
        for ($i = 0; $i < $n; $i++) {
            [$a, $b] = [$b, $a + $b];
        }

        return $a;
    }
}
