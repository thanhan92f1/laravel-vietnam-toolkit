<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VietnamToolkit\Phone\Carrier;
use VietnamToolkit\Phone\PhoneNumber;

final class PhoneNumberTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function normalizable(): iterable
    {
        yield 'national' => ['0912345678', '0912345678'];
        yield 'e164' => ['+84912345678', '0912345678'];
        yield 'country code without plus' => ['84912345678', '0912345678'];
        yield 'international prefix 00' => ['0084912345678', '0912345678'];
        yield 'trunk zero after country code' => ['+84 (0) 912 345 678', '0912345678'];
        yield 'trunk zero after bare country code' => ['840912345678', '0912345678'];
        yield 'missing leading zero' => ['912345678', '0912345678'];
        yield 'dots' => ['091.234.5678', '0912345678'];
        yield 'hyphens' => ['091-234-5678', '0912345678'];
        yield 'parentheses and spaces' => ['(091) 234 5678', '0912345678'];
        yield 'non-breaking spaces' => ["0912\u{00A0}345\u{00A0}678", '0912345678'];
        yield 'national number starting with 84' => ['0841234567', '0841234567'];
        yield '9 digits starting with 84' => ['841234567', '0841234567'];
        yield 'legacy Viettel' => ['01621234567', '0321234567'];
        yield 'legacy with country code' => ['+841691234567', '0391234567'];
        yield 'legacy with bare country code' => ['841201234567', '0701234567'];
        yield 'legacy without leading zero' => ['1881234567', '0581234567'];
    }

    #[DataProvider('normalizable')]
    public function testNormalizes(string $input, string $expected): void
    {
        self::assertSame($expected, PhoneNumber::normalize($input));
        self::assertTrue(PhoneNumber::isValid($input));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalid(): iterable
    {
        yield 'empty' => [''];
        yield 'letters' => ['09123abcde'];
        yield 'too short' => ['091234567'];
        yield 'too long' => ['09123456789'];
        yield 'fixed line Hanoi' => ['02412345678'];
        yield 'unallocated network code' => ['0201234567'];
        yield 'other country' => ['+12025550100'];
        yield 'plus in the middle' => ['09+12345678'];
        yield 'unknown legacy prefix' => ['01301234567'];
        yield 'only plus' => ['+'];
    }

    #[DataProvider('invalid')]
    public function testRejects(string $input): void
    {
        self::assertNull(PhoneNumber::normalize($input));
        self::assertFalse(PhoneNumber::isValid($input));
        self::assertNull(PhoneNumber::carrier($input));
        self::assertNull(PhoneNumber::toE164($input));
        self::assertNull(PhoneNumber::format($input));
    }

    public function testLegacyConversionCanBeDisabled(): void
    {
        self::assertNull(PhoneNumber::normalize('01621234567', convertLegacy: false));
        self::assertSame('0321234567', PhoneNumber::normalize('0321234567', convertLegacy: false));
    }

    /**
     * @return iterable<string, array{string, Carrier}>
     */
    public static function carriers(): iterable
    {
        foreach (['032', '033', '034', '035', '036', '037', '038', '039', '086', '096', '097', '098'] as $p) {
            yield "Viettel {$p}" => [$p . '1234567', Carrier::Viettel];
        }
        foreach (['081', '082', '083', '084', '085', '088', '091', '094'] as $p) {
            yield "Vinaphone {$p}" => [$p . '1234567', Carrier::Vinaphone];
        }
        foreach (['070', '076', '077', '078', '079', '089', '090', '093'] as $p) {
            yield "Mobifone {$p}" => [$p . '1234567', Carrier::Mobifone];
        }
        foreach (['052', '056', '058', '092'] as $p) {
            yield "Vietnamobile {$p}" => [$p . '1234567', Carrier::Vietnamobile];
        }
        foreach (['059', '099'] as $p) {
            yield "Gmobile {$p}" => [$p . '1234567', Carrier::Gmobile];
        }
        yield 'iTel 087' => ['0871234567', Carrier::Itel];
        yield 'Wintel 055' => ['0551234567', Carrier::Wintel];
    }

    #[DataProvider('carriers')]
    public function testDetectsCarrier(string $number, Carrier $carrier): void
    {
        self::assertSame($carrier, PhoneNumber::carrier($number));
    }

    /**
     * Retired 11-digit prefixes and the carrier that owned them (Decision 798/QD-BTTTT).
     *
     * @return iterable<string, array{string, string, Carrier}>
     */
    public static function legacyPrefixes(): iterable
    {
        $map = [
            '0120' => ['070', Carrier::Mobifone], '0121' => ['079', Carrier::Mobifone],
            '0122' => ['077', Carrier::Mobifone], '0126' => ['076', Carrier::Mobifone],
            '0128' => ['078', Carrier::Mobifone],
            '0123' => ['083', Carrier::Vinaphone], '0124' => ['084', Carrier::Vinaphone],
            '0125' => ['085', Carrier::Vinaphone], '0127' => ['081', Carrier::Vinaphone],
            '0129' => ['082', Carrier::Vinaphone],
            '0162' => ['032', Carrier::Viettel], '0163' => ['033', Carrier::Viettel],
            '0164' => ['034', Carrier::Viettel], '0165' => ['035', Carrier::Viettel],
            '0166' => ['036', Carrier::Viettel], '0167' => ['037', Carrier::Viettel],
            '0168' => ['038', Carrier::Viettel], '0169' => ['039', Carrier::Viettel],
            '0186' => ['056', Carrier::Vietnamobile], '0188' => ['058', Carrier::Vietnamobile],
            '0199' => ['059', Carrier::Gmobile],
        ];

        foreach ($map as $old => [$new, $carrier]) {
            yield $old => [$old, $new, $carrier];
        }
    }

    #[DataProvider('legacyPrefixes')]
    public function testConvertsEveryLegacyPrefix(string $old, string $new, Carrier $carrier): void
    {
        self::assertSame($new . '7654321', PhoneNumber::normalize($old . '7654321'));
        self::assertSame($carrier, PhoneNumber::carrier($old . '7654321'));
    }

    public function testFormats(): void
    {
        self::assertSame('+84912345678', PhoneNumber::toE164('0912 345 678'));
        self::assertSame('0912 345 678', PhoneNumber::format('+84912345678'));
    }

    public function testCarrierLabels(): void
    {
        self::assertSame('VinaPhone', Carrier::Vinaphone->label());
        self::assertSame('iTel', Carrier::Itel->label());
        self::assertSame('wintel', Carrier::Wintel->value);
    }
}
