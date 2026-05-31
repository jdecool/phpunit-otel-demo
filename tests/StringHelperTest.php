<?php

declare(strict_types=1);

namespace App\Tests;

use App\StringHelper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(StringHelper::class)]
final class StringHelperTest extends TestCase
{
    #[DataProvider('slugifyProvider')]
    public function testSlugify(string $input, string $expected): void
    {
        self::assertSame($expected, StringHelper::slugify($input));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function slugifyProvider(): iterable
    {
        yield 'simple' => ['Hello World', 'hello-world'];
        yield 'punctuation' => ['Hello, World!', 'hello-world'];
        yield 'multiple spaces' => ['a   b   c', 'a-b-c'];
        yield 'leading trailing' => ['  Trim Me  ', 'trim-me'];
        yield 'numbers' => ['Top 10 Songs', 'top-10-songs'];
    }

    #[DataProvider('truncateProvider')]
    public function testTruncate(string $input, int $length, string $expected): void
    {
        self::assertSame($expected, StringHelper::truncate($input, $length));
    }

    /**
     * @return iterable<string, array{string, int, string}>
     */
    public static function truncateProvider(): iterable
    {
        yield 'no truncation needed' => ['short', 10, 'short'];
        yield 'exact length' => ['exactly', 7, 'exactly'];
        yield 'truncated' => ['Hello World', 5, 'Hello...'];
        yield 'trims trailing space' => ['Hello World', 6, 'Hello...'];
    }

    public function testTruncateWithCustomSuffix(): void
    {
        self::assertSame('Hello…', StringHelper::truncate('Hello World', 5, '…'));
    }

    #[DataProvider('palindromeProvider')]
    public function testIsPalindrome(string $input, bool $expected): void
    {
        self::assertSame($expected, StringHelper::isPalindrome($input));
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function palindromeProvider(): iterable
    {
        yield 'simple palindrome' => ['racecar', true];
        yield 'sentence palindrome' => ['A man, a plan, a canal: Panama', true];
        yield 'not a palindrome' => ['hello', false];
        yield 'empty after cleanup' => ['!!!', false];
        yield 'single char' => ['a', true];
    }

    #[DataProvider('camelToSnakeProvider')]
    public function testCamelToSnake(string $input, string $expected): void
    {
        self::assertSame($expected, StringHelper::camelToSnake($input));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function camelToSnakeProvider(): iterable
    {
        yield 'simple' => ['camelCase', 'camel_case'];
        yield 'multiple words' => ['myVariableName', 'my_variable_name'];
        yield 'already lower' => ['simple', 'simple'];
        yield 'pascal case' => ['PascalCase', 'pascal_case'];
    }

    #[DataProvider('snakeToCamelProvider')]
    public function testSnakeToCamel(string $input, string $expected): void
    {
        self::assertSame($expected, StringHelper::snakeToCamel($input));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function snakeToCamelProvider(): iterable
    {
        yield 'simple' => ['snake_case', 'snakeCase'];
        yield 'multiple words' => ['my_variable_name', 'myVariableName'];
        yield 'single word' => ['simple', 'simple'];
    }

    #[DataProvider('wordCountProvider')]
    public function testWordCount(string $input, int $expected): void
    {
        self::assertSame($expected, StringHelper::wordCount($input));
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function wordCountProvider(): iterable
    {
        yield 'empty' => ['', 0];
        yield 'whitespace only' => ['   ', 0];
        yield 'single word' => ['hello', 1];
        yield 'several words' => ['the quick brown fox', 4];
        yield 'extra spaces' => ['  a  b  ', 2];
    }

    public function testReverse(): void
    {
        self::assertSame('cba', StringHelper::reverse('abc'));
    }

    public function testReverseMultibyte(): void
    {
        self::assertSame('éàè', StringHelper::reverse('èàé'));
    }
}
