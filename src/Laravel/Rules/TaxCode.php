<?php

declare(strict_types=1);

namespace VietnamToolkit\Laravel\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use VietnamToolkit\TaxCode\TaxCode as TaxCodeValidator;

/**
 * Validates a Vietnamese tax code. String alias: `vn_tax_code`
 * (`vn_tax_code:no_personal_id` to reject 12-digit personal IDs).
 */
final class TaxCode implements ValidationRule
{
    public function __construct(private readonly bool $allowPersonalId = true)
    {
    }

    /** Only enterprise / organisation codes (10 or 13 digits). */
    public static function withoutPersonalId(): self
    {
        return new self(false);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !TaxCodeValidator::isValid($value, $this->allowPersonalId)) {
            $fail('vietnam-toolkit::validation.tax_code')->translate();
        }
    }
}
