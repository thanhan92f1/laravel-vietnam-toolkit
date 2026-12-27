<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VietnamToolkit\Administrative\LegacyProvince;
use VietnamToolkit\Administrative\Province;
use VietnamToolkit\Administrative\Provinces;
use VietnamToolkit\Administrative\ProvinceType;

final class ProvincesTest extends TestCase
{
    /**
     * Appendix I of Decision 19/2025/QD-TTg, typed independently of the
     * library data so that a typo in either place fails the test.
     */
    private const DECISION_19_2025 = [
        '01' => 'Thành phố Hà Nội', '04' => 'Tỉnh Cao Bằng', '08' => 'Tỉnh Tuyên Quang',
        '11' => 'Tỉnh Điện Biên', '12' => 'Tỉnh Lai Châu', '14' => 'Tỉnh Sơn La',
        '15' => 'Tỉnh Lào Cai', '19' => 'Tỉnh Thái Nguyên', '20' => 'Tỉnh Lạng Sơn',
        '22' => 'Tỉnh Quảng Ninh', '24' => 'Tỉnh Bắc Ninh', '25' => 'Tỉnh Phú Thọ',
        '31' => 'Thành phố Hải Phòng', '33' => 'Tỉnh Hưng Yên', '37' => 'Tỉnh Ninh Bình',
        '38' => 'Tỉnh Thanh Hóa', '40' => 'Tỉnh Nghệ An', '42' => 'Tỉnh Hà Tĩnh',
        '44' => 'Tỉnh Quảng Trị', '46' => 'Thành phố Huế', '48' => 'Thành phố Đà Nẵng',
        '51' => 'Tỉnh Quảng Ngãi', '52' => 'Tỉnh Gia Lai', '56' => 'Tỉnh Khánh Hòa',
        '66' => 'Tỉnh Đắk Lắk', '68' => 'Tỉnh Lâm Đồng', '75' => 'Tỉnh Đồng Nai',
        '79' => 'Thành phố Hồ Chí Minh', '80' => 'Tỉnh Tây Ninh', '82' => 'Tỉnh Đồng Tháp',
        '86' => 'Tỉnh Vĩnh Long', '91' => 'Tỉnh An Giang', '92' => 'Thành phố Cần Thơ',
        '96' => 'Tỉnh Cà Mau',
    ];

    /**
     * Article 1 of Resolution 202/2025/QH15: new unit => former units, by name.
     */
    private const RESOLUTION_202_2025 = [
        'Tuyên Quang' => ['Hà Giang', 'Tuyên Quang'],
        'Lào Cai' => ['Yên Bái', 'Lào Cai'],
        'Thái Nguyên' => ['Bắc Kạn', 'Thái Nguyên'],
        'Phú Thọ' => ['Vĩnh Phúc', 'Hòa Bình', 'Phú Thọ'],
        'Bắc Ninh' => ['Bắc Giang', 'Bắc Ninh'],
        'Hưng Yên' => ['Thái Bình', 'Hưng Yên'],
        'Hải Phòng' => ['Hải Phòng', 'Hải Dương'],
        'Ninh Bình' => ['Hà Nam', 'Nam Định', 'Ninh Bình'],
        'Quảng Trị' => ['Quảng Bình', 'Quảng Trị'],
        'Đà Nẵng' => ['Đà Nẵng', 'Quảng Nam'],
        'Quảng Ngãi' => ['Kon Tum', 'Quảng Ngãi'],
        'Gia Lai' => ['Bình Định', 'Gia Lai'],
        'Khánh Hòa' => ['Ninh Thuận', 'Khánh Hòa'],
        'Lâm Đồng' => ['Đắk Nông', 'Bình Thuận', 'Lâm Đồng'],
        'Đắk Lắk' => ['Phú Yên', 'Đắk Lắk'],
        'Hồ Chí Minh' => ['Hồ Chí Minh', 'Bà Rịa - Vũng Tàu', 'Bình Dương'],
        'Đồng Nai' => ['Bình Phước', 'Đồng Nai'],
        'Tây Ninh' => ['Long An', 'Tây Ninh'],
        'Cần Thơ' => ['Cần Thơ', 'Sóc Trăng', 'Hậu Giang'],
        'Vĩnh Long' => ['Bến Tre', 'Trà Vinh', 'Vĩnh Long'],
        'Đồng Tháp' => ['Tiền Giang', 'Đồng Tháp'],
        'Cà Mau' => ['Bạc Liêu', 'Cà Mau'],
        'An Giang' => ['Kiên Giang', 'An Giang'],
    ];

    /** Units that Resolution 202/2025/QH15 left unchanged. */
    private const UNCHANGED = [
        'Cao Bằng', 'Điện Biên', 'Hà Tĩnh', 'Lai Châu', 'Lạng Sơn', 'Nghệ An',
        'Quảng Ninh', 'Thanh Hóa', 'Sơn La', 'Hà Nội', 'Huế',
    ];

    public function testThereAre34CurrentUnits(): void
    {
        self::assertCount(34, Provinces::all());
    }

    public function testCodesAndNamesMatchDecision19(): void
    {
        $actual = [];
        foreach (Provinces::all() as $province) {
            $actual[$province->code] = $province->fullName();
        }

        self::assertSame(self::DECISION_19_2025, $actual);
    }

    public function testTypesSplitInto28ProvincesAnd6Cities(): void
    {
        $byType = array_count_values(array_map(
            static fn (Province $p): string => $p->type->value,
            Provinces::all(),
        ));

        self::assertSame(['city' => 6, 'province' => 28], self::sorted($byType));
    }

    public function testThereAre63FormerUnits(): void
    {
        self::assertCount(63, Provinces::legacy());
        $codes = array_map(static fn (LegacyProvince $p): string => $p->code, Provinces::legacy());
        self::assertCount(63, array_unique($codes));
    }

    public function testMappingCoversEveryFormerUnitExactlyOnce(): void
    {
        $mapped = [];
        foreach (Provinces::all() as $province) {
            foreach ($province->legacyCodes as $code) {
                $mapped[] = $code;
            }
        }
        sort($mapped);

        $legacyCodes = array_map(static fn (LegacyProvince $p): string => $p->code, Provinces::legacy());
        sort($legacyCodes);

        self::assertSame($legacyCodes, $mapped);
    }

    public function testMergersMatchResolution202(): void
    {
        $merged = [];
        $unchanged = [];
        foreach (Provinces::all() as $province) {
            $names = array_map(static fn (LegacyProvince $p): string => $p->name, $province->predecessors());
            if ($province->isMerged()) {
                sort($names);
                $merged[$province->name] = $names;
            } else {
                self::assertSame([$province->name], $names);
                $unchanged[] = $province->name;
            }
        }

        $expected = [];
        foreach (self::RESOLUTION_202_2025 as $new => $old) {
            sort($old);
            $expected[$new] = $old;
        }
        ksort($expected);
        ksort($merged);

        self::assertSame($expected, $merged);

        $expectedUnchanged = self::UNCHANGED;
        sort($expectedUnchanged);
        sort($unchanged);
        self::assertSame($expectedUnchanged, $unchanged);
    }

    public function testEveryFormerUnitPointsBackToItsSuccessor(): void
    {
        foreach (Provinces::legacy() as $legacy) {
            self::assertContains($legacy->code, $legacy->successor()->legacyCodes, $legacy->name);
        }
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function successors(): iterable
    {
        yield 'Hà Giang' => ['02', 'Tuyên Quang'];
        yield 'Yên Bái' => ['15', 'Lào Cai'];
        yield 'Lào Cai keeps name but code changes' => ['10', 'Lào Cai'];
        yield 'Bình Dương' => ['74', 'Hồ Chí Minh'];
        yield 'Bà Rịa - Vũng Tàu' => ['77', 'Hồ Chí Minh'];
        yield 'Long An' => ['80', 'Tây Ninh'];
        yield 'Kiên Giang' => ['91', 'An Giang'];
        yield 'Hà Nội' => ['01', 'Hà Nội'];
        yield 'three-digit citizen ID form' => ['046', 'Huế'];
    }

    #[DataProvider('successors')]
    public function testSuccessorOf(string $legacyCode, string $name): void
    {
        self::assertSame($name, Provinces::successorOf($legacyCode)?->name);
    }

    public function testFindAcceptsDifferentCodeWidths(): void
    {
        self::assertSame('Hà Nội', Provinces::find('1')?->name);
        self::assertSame('Hà Nội', Provinces::find('01')?->name);
        self::assertSame('Hà Nội', Provinces::find('001')?->name);
        self::assertSame('01', Provinces::find(' 1 ')?->code);
        self::assertSame('Cà Mau', Provinces::find('96')?->name);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function unknownCodes(): iterable
    {
        yield 'empty' => [''];
        yield 'zero' => ['0'];
        yield 'former code that is not current' => ['02'];
        yield 'unused' => ['99'];
        yield 'letters' => ['HN'];
        yield 'too long' => ['0001'];
        yield 'negative' => ['-1'];
        yield 'hundred' => ['100'];
    }

    #[DataProvider('unknownCodes')]
    public function testFindReturnsNullForUnknownCodes(string $code): void
    {
        self::assertNull(Provinces::find($code));
    }

    public function testFindLegacy(): void
    {
        $legacy = Provinces::findLegacy('77');

        self::assertNotNull($legacy);
        self::assertSame('Bà Rịa - Vũng Tàu', $legacy->name);
        self::assertSame('Tỉnh Bà Rịa - Vũng Tàu', $legacy->fullName());
        self::assertSame(ProvinceType::Province, $legacy->type);
        self::assertSame('79', $legacy->successorCode);
        self::assertNull(Provinces::findLegacy('03'));
        self::assertNull(Provinces::successorOf('03'));
    }

    public function testLegacyCodesAreTwoDigitStrings(): void
    {
        foreach (Provinces::legacy() as $legacy) {
            self::assertMatchesRegularExpression('/^\d{2}$/', $legacy->code);
            self::assertMatchesRegularExpression('/^\d{2}$/', $legacy->successorCode);
        }
        foreach (Provinces::all() as $province) {
            self::assertMatchesRegularExpression('/^\d{2}$/', $province->code);
        }
    }

    /**
     * @param array<string, int> $counts
     * @return array<string, int>
     */
    private static function sorted(array $counts): array
    {
        ksort($counts);

        return $counts;
    }
}
