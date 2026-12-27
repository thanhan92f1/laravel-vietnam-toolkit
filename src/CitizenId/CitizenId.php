<?php

declare(strict_types=1);

namespace VietnamToolkit\CitizenId;

/**
 * The 12-digit personal identification number (số định danh cá nhân) printed
 * on citizen identity cards (CCCD / thẻ căn cước).
 *
 * Structure (Decree 137/2015/ND-CP, kept by the 2023 Law on Identification):
 * 3 digits registration place, 1 digit century and gender, 2 digits birth
 * year, 6 serial digits. The number has no check digit, so validation can
 * only reject numbers that are structurally impossible.
 */
final class CitizenId
{
    private function __construct()
    {
    }

    /**
     * @param int|null $currentYear Used to reject birth years in the future; defaults to today.
     */
    public static function isValid(string $value, ?int $currentYear = null): bool
    {
        return self::parse($value, $currentYear) !== null;
    }

    /**
     * @param int|null $currentYear Used to reject birth years in the future; defaults to today.
     */
    public static function parse(string $value, ?int $currentYear = null): ?CitizenIdInfo
    {
        $value = str_replace([' ', '.', '-'], '', trim($value));

        if (preg_match('/^\d{12}$/D', $value) !== 1) {
            return null;
        }

        $centuryDigit = (int) $value[3];
        $birthYear = 1900 + intdiv($centuryDigit, 2) * 100 + (int) substr($value, 4, 2);

        if ($birthYear > ($currentYear ?? (int) date('Y'))) {
            return null;
        }

        return new CitizenIdInfo(
            digits: $value,
            registrationCode: substr($value, 0, 3),
            gender: $centuryDigit % 2 === 0 ? Gender::Male : Gender::Female,
            birthYear: $birthYear,
            serial: substr($value, 6),
        );
    }
}
