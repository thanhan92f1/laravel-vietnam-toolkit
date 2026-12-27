<?php

declare(strict_types=1);

namespace VietnamToolkit\Phone;

/**
 * Vietnamese mobile numbers.
 *
 * Since the 2018 renumbering (Decision 798/QD-BTTTT) every mobile number has
 * ten digits in national format: a leading 0, a two-digit network code and
 * seven subscriber digits. Fixed-line numbers are not handled.
 */
final class PhoneNumber
{
    /** Network code (digits 2-3 of the national number) => carrier that was allocated the range. */
    private const PREFIXES = [
        '32' => Carrier::Viettel, '33' => Carrier::Viettel, '34' => Carrier::Viettel,
        '35' => Carrier::Viettel, '36' => Carrier::Viettel, '37' => Carrier::Viettel,
        '38' => Carrier::Viettel, '39' => Carrier::Viettel, '86' => Carrier::Viettel,
        '96' => Carrier::Viettel, '97' => Carrier::Viettel, '98' => Carrier::Viettel,

        '81' => Carrier::Vinaphone, '82' => Carrier::Vinaphone, '83' => Carrier::Vinaphone,
        '84' => Carrier::Vinaphone, '85' => Carrier::Vinaphone, '88' => Carrier::Vinaphone,
        '91' => Carrier::Vinaphone, '94' => Carrier::Vinaphone,

        '70' => Carrier::Mobifone, '76' => Carrier::Mobifone, '77' => Carrier::Mobifone,
        '78' => Carrier::Mobifone, '79' => Carrier::Mobifone, '89' => Carrier::Mobifone,
        '90' => Carrier::Mobifone, '93' => Carrier::Mobifone,

        '52' => Carrier::Vietnamobile, '56' => Carrier::Vietnamobile,
        '58' => Carrier::Vietnamobile, '92' => Carrier::Vietnamobile,

        '59' => Carrier::Gmobile, '99' => Carrier::Gmobile,

        '87' => Carrier::Itel,

        '55' => Carrier::Wintel,
    ];

    /** Retired 11-digit prefix (without the leading 0) => current 10-digit prefix (without the leading 0). */
    private const LEGACY_PREFIXES = [
        '120' => '70', '121' => '79', '122' => '77', '126' => '76', '128' => '78',
        '123' => '83', '124' => '84', '125' => '85', '127' => '81', '129' => '82',
        '162' => '32', '163' => '33', '164' => '34', '165' => '35',
        '166' => '36', '167' => '37', '168' => '38', '169' => '39',
        '186' => '56', '188' => '58',
        '199' => '59',
    ];

    private function __construct()
    {
    }

    /**
     * Normalizes to the 10-digit national format (`0912345678`).
     *
     * Accepts `+84`, `84`, `0084` and `0` prefixes, a missing leading zero,
     * spaces, dots, hyphens and parentheses. Retired 11-digit numbers
     * (`01xx...`) are converted to their current form unless
     * `$convertLegacy` is false. Returns null when the input is not a
     * mobile number with a known network code.
     */
    public static function normalize(string $value, bool $convertLegacy = true): ?string
    {
        $digits = self::stripFormatting($value);
        if ($digits === null) {
            return null;
        }

        $subscriber = self::stripCountryCode($digits);

        if ($convertLegacy && strlen($subscriber) === 10) {
            $mapped = self::LEGACY_PREFIXES[substr($subscriber, 0, 3)] ?? null;
            if ($mapped !== null) {
                $subscriber = $mapped . substr($subscriber, 3);
            }
        }

        if (strlen($subscriber) !== 9 || !isset(self::PREFIXES[substr($subscriber, 0, 2)])) {
            return null;
        }

        return '0' . $subscriber;
    }

    public static function isValid(string $value, bool $convertLegacy = true): bool
    {
        return self::normalize($value, $convertLegacy) !== null;
    }

    /** E.164 form, e.g. `+84912345678`. */
    public static function toE164(string $value, bool $convertLegacy = true): ?string
    {
        $national = self::normalize($value, $convertLegacy);

        return $national === null ? null : '+84' . substr($national, 1);
    }

    /**
     * The carrier that was originally allocated the number's range.
     *
     * Mobile number portability has been available since 2021, so a
     * subscriber may have moved to another network while keeping the number.
     * Treat the result as a hint, never for routing or billing decisions.
     */
    public static function carrier(string $value, bool $convertLegacy = true): ?Carrier
    {
        $national = self::normalize($value, $convertLegacy);

        return $national === null ? null : (self::PREFIXES[substr($national, 1, 2)] ?? null);
    }

    /**
     * Human-friendly national format, e.g. `0912 345 678`.
     */
    public static function format(string $value, bool $convertLegacy = true): ?string
    {
        $national = self::normalize($value, $convertLegacy);

        return $national === null
            ? null
            : substr($national, 0, 4) . ' ' . substr($national, 4, 3) . ' ' . substr($national, 7);
    }

    private static function stripFormatting(string $value): ?string
    {
        $value = trim($value);
        $plus = str_starts_with($value, '+');
        $digits = preg_replace('/[\s.\-()\x{00A0}]+/u', '', $plus ? substr($value, 1) : $value);

        if ($digits === null || preg_match('/^\d+$/D', $digits) !== 1) {
            return null;
        }

        if ($plus) {
            return str_starts_with($digits, '84') ? '0084' . substr($digits, 2) : null;
        }

        return $digits;
    }

    /**
     * Returns the number without country code and without the trunk prefix 0.
     */
    private static function stripCountryCode(string $digits): string
    {
        if (str_starts_with($digits, '0084')) {
            $digits = substr($digits, 4);
        } elseif (str_starts_with($digits, '84') && (strlen($digits) === 11 || strlen($digits) === 12)) {
            // International number written without "+". A national number
            // without its leading zero is only 9 (or, legacy, 10) digits, so
            // the lengths do not overlap.
            $digits = substr($digits, 2);
        }

        // Trunk prefix, also tolerated after the country code: "+84 (0) 912...".
        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return $digits;
    }
}
