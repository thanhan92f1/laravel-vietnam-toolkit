<?php

declare(strict_types=1);

namespace VietnamToolkit\Administrative;

/**
 * One of the 63 province-level units that existed until 2025-06-30.
 *
 * These codes are still printed on documents issued before the merger,
 * including the first three digits of citizen ID numbers.
 */
final readonly class LegacyProvince
{
    public function __construct(
        /** Two-digit code from Decision 124/2004/QD-TTg, e.g. "02". */
        public string $code,
        public string $name,
        public ProvinceType $type,
        /** Code of the province-level unit it belongs to since 2025-07-01. */
        public string $successorCode,
    ) {
    }

    public function fullName(): string
    {
        return $this->type->label() . ' ' . $this->name;
    }

    public function successor(): Province
    {
        $province = Provinces::find($this->successorCode);
        assert($province !== null);

        return $province;
    }
}
