<?php

declare(strict_types=1);

namespace VietnamToolkit\TaxCode;

use VietnamToolkit\CitizenId\CitizenId;

/**
 * Structural validation of Vietnamese tax codes (mã số thuế, MST).
 *
 * A valid result only means the code is well formed; it does not prove that
 * the code was issued or is still active. Use the tax authority's lookup
 * service for that.
 */
final class TaxCode
{
    /** Weights applied to digits 1..9 of a 10-digit code. */
    private const WEIGHTS = [31, 29, 23, 19, 17, 13, 7, 5, 3];

    private function __construct()
    {
    }

    public static function isValid(string $value, bool $allowPersonalId = true): bool
    {
        return self::parse($value, $allowPersonalId) !== null;
    }

    /**
     * Accepts `0123456789`, `0123456789-001`, `0123456789001` and, unless
     * disabled, a 12-digit personal identification number. Spaces and dots
     * are ignored; a hyphen is only accepted before the branch suffix.
     */
    public static function parse(string $value, bool $allowPersonalId = true): ?TaxCodeInfo
    {
        $value = str_replace([' ', '.', "\u{00A0}"], '', trim($value));

        if (preg_match('/^(\d{10})(?:-?(\d{3}))?$/D', $value, $m) === 1) {
            $parent = $m[1];
            $branch = $m[2] ?? '';

            if (!self::hasValidCheckDigit($parent)) {
                return null;
            }

            if ($branch === '') {
                return new TaxCodeInfo(TaxCodeType::Primary, $parent, $parent, null);
            }

            if ($branch === '000') {
                return null;
            }

            return new TaxCodeInfo(TaxCodeType::Branch, $parent . $branch, $parent, $branch);
        }

        if ($allowPersonalId && preg_match('/^\d{12}$/D', $value) === 1 && CitizenId::isValid($value)) {
            return new TaxCodeInfo(TaxCodeType::PersonalId, $value, null, null);
        }

        return null;
    }

    /**
     * Computes the 10th digit for the given first nine digits.
     *
     * Returns null when no check digit exists (the remainder is 0, which would
     * require the two-digit value 10); such prefixes are never issued.
     */
    public static function checkDigit(string $firstNine): ?int
    {
        if (preg_match('/^\d{9}$/D', $firstNine) !== 1) {
            throw new \InvalidArgumentException('Expected exactly nine digits.');
        }

        $sum = 0;
        foreach (self::WEIGHTS as $i => $weight) {
            $sum += (int) $firstNine[$i] * $weight;
        }

        $digit = 10 - ($sum % 11);

        return $digit === 10 ? null : $digit;
    }

    private static function hasValidCheckDigit(string $tenDigits): bool
    {
        $expected = self::checkDigit(substr($tenDigits, 0, 9));

        return $expected !== null && $expected === (int) $tenDigits[9];
    }
}
