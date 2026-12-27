<?php

declare(strict_types=1);

namespace VietnamToolkit\Laravel\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use VietnamToolkit\Phone\Carrier;
use VietnamToolkit\Phone\PhoneNumber;

/**
 * Validates a Vietnamese mobile number. String alias: `vn_phone`
 * (`vn_phone:no_legacy` to reject retired 11-digit numbers).
 */
final class Phone implements ValidationRule
{
    /** @var list<Carrier> */
    private array $carriers = [];

    public function __construct(private readonly bool $convertLegacy = true)
    {
    }

    /**
     * Restricts accepted numbers to ranges allocated to the given carriers.
     * Because of number portability this is a hint, not a guarantee.
     */
    public function carriers(Carrier ...$carriers): self
    {
        $clone = clone $this;
        $clone->carriers = array_values($carriers);

        return $clone;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $carrier = is_string($value) ? PhoneNumber::carrier($value, $this->convertLegacy) : null;

        if ($carrier === null || ($this->carriers !== [] && !in_array($carrier, $this->carriers, true))) {
            $fail('vietnam-toolkit::validation.phone')->translate();
        }
    }
}
