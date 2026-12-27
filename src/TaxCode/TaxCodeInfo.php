<?php

declare(strict_types=1);

namespace VietnamToolkit\TaxCode;

final readonly class TaxCodeInfo
{
    public function __construct(
        public TaxCodeType $type,
        /** Digits only, without separators. */
        public string $digits,
        /** The 10-digit parent code for primary and branch codes, null for personal IDs. */
        public ?string $parent,
        /** The 3-digit branch suffix, only for branch codes. */
        public ?string $branch,
    ) {
    }

    /**
     * Canonical display form: `0123456789`, `0123456789-001` or the 12 digits.
     */
    public function formatted(): string
    {
        if ($this->type === TaxCodeType::Branch) {
            return $this->parent . '-' . $this->branch;
        }

        return $this->digits;
    }
}
