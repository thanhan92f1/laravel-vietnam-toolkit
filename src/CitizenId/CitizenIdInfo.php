<?php

declare(strict_types=1);

namespace VietnamToolkit\CitizenId;

use VietnamToolkit\Administrative\LegacyProvince;
use VietnamToolkit\Administrative\Provinces;

final readonly class CitizenIdInfo
{
    public function __construct(
        public string $digits,
        /** Three digits: province (or country) where the birth was registered. */
        public string $registrationCode,
        public Gender $gender,
        public int $birthYear,
        /** The last six digits, a sequence number without further meaning. */
        public string $serial,
    ) {
    }

    /**
     * The province (one of the 63 units that existed before 2025-07-01) whose
     * code appears in the ID, or null when the code is not a known province
     * code, for example a country code used for births registered abroad.
     */
    public function registrationProvince(): ?LegacyProvince
    {
        if ($this->registrationCode[0] !== '0') {
            return null;
        }

        return Provinces::findLegacy(substr($this->registrationCode, 1));
    }
}
