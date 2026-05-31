<?php

declare(strict_types=1);

namespace App;

/**
 * Pure string utility functions.
 */
final class StringHelper
{
    public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';

        return trim($text, '-');
    }

    public static function truncate(string $text, int $length, string $suffix = '...'): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $length)) . $suffix;
    }

    public static function isPalindrome(string $text): bool
    {
        $normalized = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $text) ?? '');

        return $normalized !== '' && $normalized === strrev($normalized);
    }

    public static function camelToSnake(string $text): string
    {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $text) ?? '');
    }

    public static function snakeToCamel(string $text): string
    {
        return lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $text))));
    }

    public static function wordCount(string $text): int
    {
        $trimmed = trim($text);

        return $trimmed === '' ? 0 : count(preg_split('/\s+/', $trimmed) ?: []);
    }

    public static function reverse(string $text): string
    {
        return implode('', array_reverse(mb_str_split($text)));
    }
}
