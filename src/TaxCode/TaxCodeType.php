<?php

declare(strict_types=1);

namespace VietnamToolkit\TaxCode;

enum TaxCodeType: string
{
    /** 10-digit code of an enterprise, organisation or (before 2025-07-01) individual. */
    case Primary = 'primary';

    /** 13-digit code of a dependent unit: the parent's 10 digits plus a 3-digit suffix. */
    case Branch = 'branch';

    /** 12-digit personal identification number, used as the tax code of individuals since 2025-07-01. */
    case PersonalId = 'personal_id';
}
