<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VietnamToolkit\TaxCode\TaxCode;
use VietnamToolkit\TaxCode\TaxCodeType;

final class TaxCodeTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function validCodes(): iterable
    {
        yield 'primary' => ['0100112437'];
        yield 'primary 2' => ['0314409058'];
        yield 'remainder 1 gives check digit 9' => ['0010000009'];
        yield 'synthetic' => ['0100000003'];
        yield 'branch with hyphen' => ['0314409058-002'];
        yield 'branch without hyphen' => ['0314409058002'];
        yield 'branch 999' => ['0100112437-999'];
        yield 'surrounding whitespace' => ["  0100112437\n"];
        yield 'dotted' => ['01.00.112.437'];
        yield 'spaced branch' => ['0100112437 - 001'];
    }

    #[DataProvider('validCodes')]
    public function testAcceptsValidCodes(string $code): void
    {
        self::assertTrue(TaxCode::isValid($code));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidCodes(): iterable
    {
        yield 'empty' => [''];
        yield 'letters' => ['01001124AB'];
        yield 'wrong check digit' => ['0100112436'];
        yield 'remainder 0 has no check digit' => ['0000000000'];
        yield 'nine digits' => ['010011243'];
        yield 'eleven digits' => ['01001124370'];
        yield 'branch 000' => ['0100112437-000'];
        yield 'short branch' => ['0100112437-01'];
        yield 'double hyphen' => ['0100112437--001'];
        yield 'branch of invalid parent' => ['0100112436-001'];
        yield 'hyphen in wrong place' => ['01001-12437'];
        yield 'fourteen digits' => ['01001124370011'];
        yield 'unicode digits' => ['０１００１１２４３７'];
    }

    #[DataProvider('invalidCodes')]
    public function testRejectsInvalidCodes(string $code): void
    {
        self::assertFalse(TaxCode::isValid($code));
        self::assertNull(TaxCode::parse($code));
    }

    public function testParsesPrimaryCode(): void
    {
        $info = TaxCode::parse('0100112437');

        self::assertNotNull($info);
        self::assertSame(TaxCodeType::Primary, $info->type);
        self::assertSame('0100112437', $info->digits);
        self::assertSame('0100112437', $info->parent);
        self::assertNull($info->branch);
        self::assertSame('0100112437', $info->formatted());
    }

    public function testParsesBranchCode(): void
    {
        $info = TaxCode::parse('0314409058002');

        self::assertNotNull($info);
        self::assertSame(TaxCodeType::Branch, $info->type);
        self::assertSame('0314409058002', $info->digits);
        self::assertSame('0314409058', $info->parent);
        self::assertSame('002', $info->branch);
        self::assertSame('0314409058-002', $info->formatted());
    }

    public function testAcceptsPersonalIdentificationNumberAsTaxCode(): void
    {
        $info = TaxCode::parse('001090012345');

        self::assertNotNull($info);
        self::assertSame(TaxCodeType::PersonalId, $info->type);
        self::assertNull($info->parent);
        self::assertSame('001090012345', $info->formatted());
    }

    public function testPersonalIdentificationNumberCanBeDisallowed(): void
    {
        self::assertFalse(TaxCode::isValid('001090012345', allowPersonalId: false));
        self::assertTrue(TaxCode::isValid('0100112437', allowPersonalId: false));
    }

    public function testRejectsPersonalIdWithImpossibleBirthYear(): void
    {
        // Century digit 8 means born in the 2300s.
        self::assertFalse(TaxCode::isValid('001890012345'));
    }

    public function testComputesCheckDigit(): void
    {
        self::assertSame(7, TaxCode::checkDigit('010011243'));
        self::assertSame(8, TaxCode::checkDigit('031440905'));
        self::assertSame(9, TaxCode::checkDigit('001000000'));
        self::assertNull(TaxCode::checkDigit('000000000'));
    }

    public function testCheckDigitRequiresNineDigits(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        TaxCode::checkDigit('12345678');
    }

    public function testExactlyOneCheckDigitIsAcceptedForEveryIssuablePrefix(): void
    {
        for ($n = 100000000; $n < 100000000 + 500; $n++) {
            $prefix = sprintf('%09d', $n * 7 % 1000000000);
            $expected = TaxCode::checkDigit($prefix);

            for ($digit = 0; $digit <= 9; $digit++) {
                self::assertSame(
                    $expected === $digit,
                    TaxCode::isValid($prefix . $digit, allowPersonalId: false),
                    "Prefix {$prefix} with check digit {$digit}",
                );
            }
        }
    }
}
