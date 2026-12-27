<?php

declare(strict_types=1);

namespace VietnamToolkit\Administrative;

enum ProvinceType: string
{
    /** Tỉnh. */
    case Province = 'province';

    /** Thành phố trực thuộc trung ương (centrally governed city). */
    case City = 'city';

    public function label(): string
    {
        return match ($this) {
            self::Province => 'Tỉnh',
            self::City => 'Thành phố',
        };
    }
}
