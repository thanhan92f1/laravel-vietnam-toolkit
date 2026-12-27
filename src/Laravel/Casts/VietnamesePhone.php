<?php

declare(strict_types=1);

namespace VietnamToolkit\Laravel\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use VietnamToolkit\Phone\PhoneNumber;

/**
 * Stores mobile numbers in one canonical form.
 *
 *     protected function casts(): array
 *     {
 *         return ['phone' => VietnamesePhone::class];          // 0912345678
 *         // or   ['phone' => VietnamesePhone::class.':e164'];  // +84912345678
 *     }
 *
 * Values that are not valid mobile numbers are stored unchanged, so validate
 * input first; the cast never throws or silently drops data.
 *
 * @implements CastsAttributes<string|null, string|null>
 */
final class VietnamesePhone implements CastsAttributes
{
    private readonly bool $e164;

    public function __construct(string $format = 'national')
    {
        if (!in_array($format, ['national', 'e164'], true)) {
            throw new \InvalidArgumentException('Phone cast format must be "national" or "e164".');
        }

        $this->e164 = $format === 'e164';
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return $value === null ? null : (string) $value;
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_string($value) && !is_int($value)) {
            throw new \InvalidArgumentException("The {$key} attribute must be a string.");
        }

        $value = (string) $value;
        $normalized = $this->e164 ? PhoneNumber::toE164($value) : PhoneNumber::normalize($value);

        return $normalized ?? $value;
    }
}
