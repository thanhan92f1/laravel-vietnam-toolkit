<?php

declare(strict_types=1);

namespace VietnamToolkit\Money;

/**
 * Formatting of Vietnamese đồng amounts.
 *
 * VND has no minor unit in practice, so amounts are integers. Digit strings
 * are accepted for values beyond PHP_INT_MAX.
 */
final class Vnd
{
    private function __construct()
    {
    }

    /**
     * `Vnd::format(1234567)` returns "1.234.567 ₫".
     *
     * @param int|string $amount An integer, or a string of digits with an optional leading "-".
     * @param string $symbol Appended after a space; use "" for none, "đ" or "VND" as needed.
     */
    public static function format(int|string $amount, string $symbol = '₫', string $thousandsSeparator = '.'): string
    {
        $string = is_int($amount) ? (string) $amount : trim($amount);

        if (preg_match('/^(-?)(\d+)$/D', $string, $m) !== 1) {
            throw new \InvalidArgumentException('Expected an integer or a string of digits.');
        }

        $digits = ltrim($m[2], '0');
        if ($digits === '') {
            $digits = '0';
        }
        $sign = $digits === '0' ? '' : $m[1];

        $head = strlen($digits) % 3 ?: 3;
        $groups = [substr($digits, 0, $head)];
        if (strlen($digits) > $head) {
            array_push($groups, ...str_split(substr($digits, $head), 3));
        }
        $grouped = implode($thousandsSeparator, $groups);
        $formatted = $sign . $grouped;

        return $symbol === '' ? $formatted : $formatted . ' ' . $symbol;
    }

    /**
     * Shorthand for {@see NumberToWords::vnd()}.
     *
     * @param int|string $amount
     */
    public static function words(int|string $amount, ?WordsOptions $options = null): string
    {
        return NumberToWords::vnd($amount, $options);
    }
}
