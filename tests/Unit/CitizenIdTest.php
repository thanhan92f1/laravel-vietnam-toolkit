<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VietnamToolkit\CitizenId\CitizenId;
use VietnamToolkit\CitizenId\Gender;

final class CitizenIdTest extends TestCase
{
    public function testParsesStructure(): void
    {
        $info = CitizenId::parse('001090012345', 2026);

        self::assertNotNull($info);
        self::assertSame('001090012345', $info->digits);
        self::assertSame('001', $info->registrationCode);
        self::assertSame(Gender::Male, $info->gender);
        self::assertSame(1990, $info->birthYear);
        self::assertSame('012345', $info->serial);
        self::assertSame('Hà Nội', $info->registrationProvince()?->name);
    }

    /**
     * @return iterable<string, array{string, Gender, int}>
     */
    public static function centuryDigits(): iterable
    {
        yield '0: male, 20th century' => ['079085000001', Gender::Male, 1985];
        yield '1: female, 20th century' => ['079185000001', Gender::Female, 1985];
        yield '2: male, 21st century' => ['079205000001', Gender::Male, 2005];
        yield '3: female, 21st century' => ['079305000001', Gender::Female, 2005];
        yield '0 with year 00' => ['079000000001', Gender::Male, 1900];
        yield '3 with year 26' => ['079326000001', Gender::Female, 2026];
    }

    #[DataProvider('centuryDigits')]
    public function testDecodesCenturyAndGender(string $id, Gender $gender, int $year): void
    {
        $info = CitizenId::parse($id, 2026);

        self::assertNotNull($info);
        self::assertSame($gender, $info->gender);
        self::assertSame($year, $info->birthYear);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidIds(): iterable
    {
        yield 'empty' => [''];
        yield 'eleven digits' => ['00109001234'];
        yield 'thirteen digits' => ['0010900123456'];
        yield 'letters' => ['00109001234A'];
        yield 'born next year' => ['001227000001'];
        yield '22nd century' => ['001400000001'];
        yield '24th century' => ['001999000001'];
        yield 'old 9-digit ID' => ['012345678'];
    }

    #[DataProvider('invalidIds')]
    public function testRejectsImpossibleIds(string $id): void
    {
        self::assertFalse(CitizenId::isValid($id, 2026));
    }

    public function testCurrentYearDefaultsToToday(): void
    {
        $nextYear = ((int) date('Y')) + 1;
        $yy = sprintf('%02d', $nextYear % 100);
        $centuryDigit = intdiv($nextYear - 1900, 100) * 2;

        self::assertFalse(CitizenId::isValid('001' . $centuryDigit . $yy . '000001'));
        self::assertTrue(CitizenId::isValid('001090000001'));
    }

    public function testIgnoresSpacesAndSeparators(): void
    {
        self::assertTrue(CitizenId::isValid('001 090 012 345', 2026));
        self::assertTrue(CitizenId::isValid('001.090.012.345', 2026));
    }

    public function testResolvesFormerProvinceAndItsSuccessor(): void
    {
        $province = CitizenId::parse('002199000123', 2026)?->registrationProvince();

        self::assertNotNull($province);
        self::assertSame('Hà Giang', $province->name);
        self::assertSame('Tuyên Quang', $province->successor()->name);
    }

    public function testUnknownRegistrationCodeIsNotAProvince(): void
    {
        // Births registered abroad carry a country code instead of a province code.
        $info = CitizenId::parse('300090000001', 2026);

        self::assertNotNull($info);
        self::assertNull($info->registrationProvince());
        self::assertNull(CitizenId::parse('097090000001', 2026)?->registrationProvince());
    }
}
