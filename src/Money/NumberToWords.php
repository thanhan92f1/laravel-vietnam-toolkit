<?php

declare(strict_types=1);

namespace VietnamToolkit\Money;

/**
 * Spells integers in Vietnamese, e.g. for the "amount in words" line of an
 * invoice (số tiền bằng chữ).
 *
 * Integers and digit strings of any length are accepted. Above 10^9 the
 * scale word "tỷ" repeats: 10^12 is "một nghìn tỷ", 10^18 is "một tỷ tỷ".
 */
final class NumberToWords
{
    private const DIGITS = ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín'];

    private function __construct()
    {
    }

    /**
     * @param int|string $number An integer, or a string of digits with an optional leading "-".
     */
    public static function convert(int|string $number, ?WordsOptions $options = null): string
    {
        $options ??= new WordsOptions();
        [$negative, $digits] = self::split($number);

        if ($digits === '0') {
            return self::DIGITS[0];
        }

        $words = self::spellDigits($digits, true, $options);

        return ($negative ? 'âm ' : '') . $words;
    }

    /**
     * Invoice style: capitalised, followed by "đồng".
     * `NumberToWords::vnd(105000)` returns "Một trăm linh năm nghìn đồng".
     *
     * @param int|string $amount An integer, or a string of digits with an optional leading "-".
     */
    public static function vnd(int|string $amount, ?WordsOptions $options = null, string $suffix = 'đồng'): string
    {
        $words = self::convert($amount, $options);
        if ($suffix !== '') {
            $words .= ' ' . $suffix;
        }

        return mb_strtoupper(mb_substr($words, 0, 1)) . mb_substr($words, 1);
    }

    /**
     * @return array{bool, string} Sign and canonical digits without leading zeros.
     */
    private static function split(int|string $number): array
    {
        $string = is_int($number) ? (string) $number : trim($number);

        if (preg_match('/^(-?)(\d+)$/D', $string, $m) !== 1) {
            throw new \InvalidArgumentException('Expected an integer or a string of digits.');
        }

        $digits = ltrim($m[2], '0');
        if ($digits === '') {
            return [false, '0'];
        }

        return [$m[1] === '-', $digits];
    }

    /**
     * Spells a positive number given as digits without leading zeros.
     * Recurses on the part above 10^9 so that "tỷ" can repeat.
     */
    private static function spellDigits(string $digits, bool $leading, WordsOptions $options): string
    {
        $length = strlen($digits);
        if ($length <= 9) {
            return self::spellBelowBillion($digits, $leading, $options);
        }

        $high = substr($digits, 0, $length - 9);
        $low = substr($digits, -9);

        $words = self::spellDigits($high, $leading, $options) . ' tỷ';
        if ((int) $low > 0) {
            $words .= ' ' . self::spellBelowBillion($low, false, $options);
        }

        return $words;
    }

    /**
     * Spells up to nine digits. When `$leading` is false the number follows a
     * larger unit, so a group like 005 becomes "không trăm linh năm".
     */
    private static function spellBelowBillion(string $digits, bool $leading, WordsOptions $options): string
    {
        $digits = str_pad($digits, 9, '0', STR_PAD_LEFT);
        $groups = [substr($digits, 0, 3), substr($digits, 3, 3), substr($digits, 6, 3)];
        $scales = ['triệu', $options->thousand, ''];

        $parts = [];
        foreach ($groups as $i => $group) {
            if ($group === '000') {
                continue;
            }

            $isFirst = $leading && $parts === [];
            $parts[] = self::spellGroup($group, !$isFirst, $options);
            if ($scales[$i] !== '') {
                $parts[] = $scales[$i];
            }
        }

        return implode(' ', $parts);
    }

    /**
     * Spells a non-zero three-digit group.
     *
     * @param bool $full Whether to say the hundreds even when zero ("không trăm").
     */
    private static function spellGroup(string $group, bool $full, WordsOptions $options): string
    {
        $hundreds = (int) $group[0];
        $tens = (int) $group[1];
        $units = (int) $group[2];

        $words = [];
        $saidHundreds = $full || $hundreds > 0;
        if ($saidHundreds) {
            $words[] = self::word($hundreds);
            $words[] = 'trăm';
        }

        if ($tens === 0) {
            if ($units > 0) {
                if ($saidHundreds) {
                    $words[] = $options->zeroTens;
                }
                $words[] = self::word($units);
            }

            return implode(' ', $words);
        }

        if ($tens === 1) {
            $words[] = 'mười';
        } else {
            $words[] = self::word($tens);
            $words[] = 'mươi';
        }

        $words[] = match (true) {
            $units === 0 => null,
            $units === 1 && $tens >= 2 && $options->mot => 'mốt',
            $units === 4 && $tens >= 2 && $options->tu => 'tư',
            $units === 5 && $tens === 1 => 'lăm',
            $units === 5 => $options->lam,
            default => self::word($units),
        };

        return implode(' ', array_filter($words, static fn (?string $w): bool => $w !== null));
    }

    private static function word(int $digit): string
    {
        return self::DIGITS[$digit] ?? throw new \LogicException("Not a digit: {$digit}");
    }
}
