<?php

declare(strict_types=1);

namespace VietnamToolkit\Phone;

enum Carrier: string
{
    case Viettel = 'viettel';
    case Vinaphone = 'vinaphone';
    case Mobifone = 'mobifone';
    case Vietnamobile = 'vietnamobile';
    case Gmobile = 'gmobile';
    /** Indochina Telecom (iTel), a mobile virtual network operator. */
    case Itel = 'itel';
    /** Wintel, formerly sold as Reddi, a mobile virtual network operator. */
    case Wintel = 'wintel';

    public function label(): string
    {
        return match ($this) {
            self::Viettel => 'Viettel',
            self::Vinaphone => 'VinaPhone',
            self::Mobifone => 'MobiFone',
            self::Vietnamobile => 'Vietnamobile',
            self::Gmobile => 'Gmobile',
            self::Itel => 'iTel',
            self::Wintel => 'Wintel',
        };
    }
}
