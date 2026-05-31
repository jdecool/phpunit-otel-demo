<?php

declare(strict_types=1);

namespace App\Tests;

use App\Validator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Validator::class)]
final class ValidatorTest extends TestCase
{
    #[DataProvider('emailProvider')]
    public function testIsEmail(string $value, bool $expected): void
    {
        self::assertSame($expected, Validator::isEmail($value));
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function emailProvider(): iterable
    {
        yield 'simple' => ['user@example.com', true];
        yield 'with subdomain' => ['user@mail.example.com', true];
        yield 'with plus' => ['user+tag@example.com', true];
        yield 'missing at' => ['userexample.com', false];
        yield 'missing domain' => ['user@', false];
        yield 'empty' => ['', false];
        yield 'spaces' => ['user @example.com', false];
    }

    #[DataProvider('urlProvider')]
    public function testIsUrl(string $value, bool $expected): void
    {
        self::assertSame($expected, Validator::isUrl($value));
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function urlProvider(): iterable
    {
        yield 'https' => ['https://example.com', true];
        yield 'http with path' => ['http://example.com/path?q=1', true];
        yield 'no scheme' => ['example.com', false];
        yield 'empty' => ['', false];
    }

    #[DataProvider('luhnProvider')]
    public function testIsValidLuhn(string $number, bool $expected): void
    {
        self::assertSame($expected, Validator::isValidLuhn($number));
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function luhnProvider(): iterable
    {
        yield 'valid visa' => ['4539148803436467', true];
        yield 'valid simple' => ['79927398713', true];
        yield 'invalid simple' => ['79927398710', false];
        yield 'contains letters' => ['1234abcd', false];
        yield 'empty' => ['', false];
    }

    #[DataProvider('passwordProvider')]
    public function testIsStrongPassword(string $password, bool $expected): void
    {
        self::assertSame($expected, Validator::isStrongPassword($password));
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function passwordProvider(): iterable
    {
        yield 'strong' => ['Abcd123!', true];
        yield 'too short' => ['Ab1!', false];
        yield 'no uppercase' => ['abcd123!', false];
        yield 'no lowercase' => ['ABCD123!', false];
        yield 'no digit' => ['Abcdefg!', false];
        yield 'no special' => ['Abcd1234', false];
    }

    #[DataProvider('rangeProvider')]
    public function testIsInRange(int|float $value, int|float $min, int|float $max, bool $expected): void
    {
        self::assertSame($expected, Validator::isInRange($value, $min, $max));
    }

    /**
     * @return iterable<string, array{int|float, int|float, int|float, bool}>
     */
    public static function rangeProvider(): iterable
    {
        yield 'inside' => [5, 1, 10, true];
        yield 'on lower bound' => [1, 1, 10, true];
        yield 'on upper bound' => [10, 1, 10, true];
        yield 'below' => [0, 1, 10, false];
        yield 'above' => [11, 1, 10, false];
        yield 'float inside' => [2.5, 2.0, 3.0, true];
    }
}
