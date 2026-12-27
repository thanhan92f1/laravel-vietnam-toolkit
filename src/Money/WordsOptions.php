<?php

declare(strict_types=1);

namespace VietnamToolkit\Money;

/**
 * Regional and stylistic choices when spelling numbers in Vietnamese.
 *
 * The defaults follow the most common invoice style:
 * "một trăm linh năm nghìn", "hai mươi mốt", "hai mươi bốn", "hai mươi lăm".
 */
final readonly class WordsOptions
{
    public function __construct(
        /** Word for a zero tens digit before a unit: "linh" (default) or "lẻ". */
        public string $zeroTens = 'linh',
        /** Word for 1 000: "nghìn" (default) or "ngàn". */
        public string $thousand = 'nghìn',
        /** Say "mốt" instead of "một" for a final 1 after tens >= 2 ("hai mươi mốt"). */
        public bool $mot = true,
        /** Say "tư" instead of "bốn" for a final 4 after tens >= 2 ("hai mươi tư"). */
        public bool $tu = false,
        /**
         * Word for a final 5 after any tens digit: "lăm" (default) or "nhăm".
         * "nhăm" is only used after tens >= 2; "mười lăm" is always "lăm".
         */
        public string $lam = 'lăm',
    ) {
        if (!in_array($zeroTens, ['linh', 'lẻ'], true)) {
            throw new \InvalidArgumentException('zeroTens must be "linh" or "lẻ".');
        }
        if (!in_array($thousand, ['nghìn', 'ngàn'], true)) {
            throw new \InvalidArgumentException('thousand must be "nghìn" or "ngàn".');
        }
        if (!in_array($lam, ['lăm', 'nhăm'], true)) {
            throw new \InvalidArgumentException('lam must be "lăm" or "nhăm".');
        }
    }

    /** Southern style: "lẻ" and "ngàn". */
    public static function southern(): self
    {
        return new self(zeroTens: 'lẻ', thousand: 'ngàn');
    }
}
