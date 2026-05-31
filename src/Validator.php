<?php

declare(strict_types=1);

namespace App;

/**
 * Stateless validation helpers.
 */
final class Validator
{
    public static function isEmail(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function isUrl(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validates a string of digits with the Luhn algorithm (e.g. credit cards).
     */
    public static function isValidLuhn(string $number): bool
    {
        if (!ctype_digit($number) || $number === '') {
            return false;
        }

        $sum = 0;
        $digits = str_split($number);
        $parity = count($digits) % 2;

        foreach ($digits as $index => $digit) {
            $value = (int) $digit;

            if ($index % 2 === $parity) {
                $value *= 2;
                if ($value > 9) {
                    $value -= 9;
                }
            }

            $sum += $value;
        }

        return $sum % 10 === 0;
    }

    public static function isStrongPassword(string $password): bool
    {
        return strlen($password) >= 8
            && preg_match('/[A-Z]/', $password) === 1
            && preg_match('/[a-z]/', $password) === 1
            && preg_match('/\d/', $password) === 1
            && preg_match('/[^A-Za-z0-9]/', $password) === 1;
    }

    public static function isInRange(int|float $value, int|float $min, int|float $max): bool
    {
        return $value >= $min && $value <= $max;
    }
}
