<?php

declare(strict_types=1);

namespace VietnamToolkit\Laravel\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use VietnamToolkit\CitizenId\CitizenId as CitizenIdValidator;

/**
 * Validates a 12-digit personal identification number (CCCD).
 * String alias: `vn_citizen_id`.
 */
final class CitizenId implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !CitizenIdValidator::isValid($value)) {
            $fail('vietnam-toolkit::validation.citizen_id')->translate();
        }
    }
}
