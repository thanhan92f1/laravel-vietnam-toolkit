<?php

declare(strict_types=1);

namespace VietnamToolkit\Administrative;

/**
 * A province-level unit in force since 2025-07-01.
 */
final readonly class Province
{
    /**
     * @param list<string> $legacyCodes Codes of the former provinces merged into this one.
     */
    public function __construct(
        /** Two-digit code from Decision 19/2025/QD-TTg, e.g. "01". */
        public string $code,
        /** Short name without the type prefix, e.g. "Hà Nội". */
        public string $name,
        public ProvinceType $type,
        public array $legacyCodes,
    ) {
    }

    /** Official name with its type prefix, e.g. "Thành phố Hà Nội". */
    public function fullName(): string
    {
        return $this->type->label() . ' ' . $this->name;
    }

    /** True when the unit was formed by merging two or more former provinces. */
    public function isMerged(): bool
    {
        return count($this->legacyCodes) > 1;
    }

    /**
     * @return list<LegacyProvince>
     */
    public function predecessors(): array
    {
        $result = [];
        foreach ($this->legacyCodes as $code) {
            $legacy = Provinces::findLegacy($code);
            if ($legacy !== null) {
                $result[] = $legacy;
            }
        }

        return $result;
    }
}
