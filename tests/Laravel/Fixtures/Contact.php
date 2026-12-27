<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Laravel\Fixtures;

use Illuminate\Database\Eloquent\Model;
use VietnamToolkit\Laravel\Casts\VietnamesePhone;

/**
 * @property int $id
 * @property string|null $phone
 * @property string|null $phone_e164
 */
final class Contact extends Model
{
    public $timestamps = false;

    protected $table = 'contacts';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phone' => VietnamesePhone::class,
            'phone_e164' => VietnamesePhone::class . ':e164',
        ];
    }
}
