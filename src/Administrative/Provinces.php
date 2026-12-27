<?php

declare(strict_types=1);

namespace VietnamToolkit\Administrative;

/**
 * Province-level administrative units of Vietnam.
 *
 * Current units: Resolution 202/2025/QH15 of the National Assembly (local
 * governments operating from 2025-07-01), codes from Decision 19/2025/QD-TTg.
 * Former units and codes: Decision 124/2004/QD-TTg and later amendments, as
 * they stood on 2025-06-30.
 *
 * Commune-level units (wards and communes) are not included.
 */
final class Provinces
{
    private const P = ProvinceType::Province;
    private const C = ProvinceType::City;

    /**
     * Current code => [name, type, former codes].
     *
     * Note that PHP turns numeric string keys such as '10' into integers.
     */
    private const CURRENT = [
        '01' => ['Hà Nội', self::C, ['01']],
        '04' => ['Cao Bằng', self::P, ['04']],
        '08' => ['Tuyên Quang', self::P, ['02', '08']],
        '11' => ['Điện Biên', self::P, ['11']],
        '12' => ['Lai Châu', self::P, ['12']],
        '14' => ['Sơn La', self::P, ['14']],
        '15' => ['Lào Cai', self::P, ['10', '15']],
        '19' => ['Thái Nguyên', self::P, ['06', '19']],
        '20' => ['Lạng Sơn', self::P, ['20']],
        '22' => ['Quảng Ninh', self::P, ['22']],
        '24' => ['Bắc Ninh', self::P, ['24', '27']],
        '25' => ['Phú Thọ', self::P, ['17', '25', '26']],
        '31' => ['Hải Phòng', self::C, ['30', '31']],
        '33' => ['Hưng Yên', self::P, ['33', '34']],
        '37' => ['Ninh Bình', self::P, ['35', '36', '37']],
        '38' => ['Thanh Hóa', self::P, ['38']],
        '40' => ['Nghệ An', self::P, ['40']],
        '42' => ['Hà Tĩnh', self::P, ['42']],
        '44' => ['Quảng Trị', self::P, ['44', '45']],
        '46' => ['Huế', self::C, ['46']],
        '48' => ['Đà Nẵng', self::C, ['48', '49']],
        '51' => ['Quảng Ngãi', self::P, ['51', '62']],
        '52' => ['Gia Lai', self::P, ['52', '64']],
        '56' => ['Khánh Hòa', self::P, ['56', '58']],
        '66' => ['Đắk Lắk', self::P, ['54', '66']],
        '68' => ['Lâm Đồng', self::P, ['60', '67', '68']],
        '75' => ['Đồng Nai', self::P, ['70', '75']],
        '79' => ['Hồ Chí Minh', self::C, ['74', '77', '79']],
        '80' => ['Tây Ninh', self::P, ['72', '80']],
        '82' => ['Đồng Tháp', self::P, ['82', '87']],
        '86' => ['Vĩnh Long', self::P, ['83', '84', '86']],
        '91' => ['An Giang', self::P, ['89', '91']],
        '92' => ['Cần Thơ', self::C, ['92', '93', '94']],
        '96' => ['Cà Mau', self::P, ['95', '96']],
    ];

    /**
     * Former code => [name, type] as of 2025-06-30.
     *
     * Huế (code 46) was the province of Thừa Thiên Huế until 2024-12-31.
     */
    private const LEGACY = [
        '01' => ['Hà Nội', self::C],
        '02' => ['Hà Giang', self::P],
        '04' => ['Cao Bằng', self::P],
        '06' => ['Bắc Kạn', self::P],
        '08' => ['Tuyên Quang', self::P],
        '10' => ['Lào Cai', self::P],
        '11' => ['Điện Biên', self::P],
        '12' => ['Lai Châu', self::P],
        '14' => ['Sơn La', self::P],
        '15' => ['Yên Bái', self::P],
        '17' => ['Hòa Bình', self::P],
        '19' => ['Thái Nguyên', self::P],
        '20' => ['Lạng Sơn', self::P],
        '22' => ['Quảng Ninh', self::P],
        '24' => ['Bắc Giang', self::P],
        '25' => ['Phú Thọ', self::P],
        '26' => ['Vĩnh Phúc', self::P],
        '27' => ['Bắc Ninh', self::P],
        '30' => ['Hải Dương', self::P],
        '31' => ['Hải Phòng', self::C],
        '33' => ['Hưng Yên', self::P],
        '34' => ['Thái Bình', self::P],
        '35' => ['Hà Nam', self::P],
        '36' => ['Nam Định', self::P],
        '37' => ['Ninh Bình', self::P],
        '38' => ['Thanh Hóa', self::P],
        '40' => ['Nghệ An', self::P],
        '42' => ['Hà Tĩnh', self::P],
        '44' => ['Quảng Bình', self::P],
        '45' => ['Quảng Trị', self::P],
        '46' => ['Huế', self::C],
        '48' => ['Đà Nẵng', self::C],
        '49' => ['Quảng Nam', self::P],
        '51' => ['Quảng Ngãi', self::P],
        '52' => ['Bình Định', self::P],
        '54' => ['Phú Yên', self::P],
        '56' => ['Khánh Hòa', self::P],
        '58' => ['Ninh Thuận', self::P],
        '60' => ['Bình Thuận', self::P],
        '62' => ['Kon Tum', self::P],
        '64' => ['Gia Lai', self::P],
        '66' => ['Đắk Lắk', self::P],
        '67' => ['Đắk Nông', self::P],
        '68' => ['Lâm Đồng', self::P],
        '70' => ['Bình Phước', self::P],
        '72' => ['Tây Ninh', self::P],
        '74' => ['Bình Dương', self::P],
        '75' => ['Đồng Nai', self::P],
        '77' => ['Bà Rịa - Vũng Tàu', self::P],
        '79' => ['Hồ Chí Minh', self::C],
        '80' => ['Long An', self::P],
        '82' => ['Tiền Giang', self::P],
        '83' => ['Bến Tre', self::P],
        '84' => ['Trà Vinh', self::P],
        '86' => ['Vĩnh Long', self::P],
        '87' => ['Đồng Tháp', self::P],
        '89' => ['An Giang', self::P],
        '91' => ['Kiên Giang', self::P],
        '92' => ['Cần Thơ', self::C],
        '93' => ['Hậu Giang', self::P],
        '94' => ['Sóc Trăng', self::P],
        '95' => ['Bạc Liêu', self::P],
        '96' => ['Cà Mau', self::P],
    ];

    /** @var array<int, Province>|null */
    private static ?array $current = null;

    /** @var array<int, LegacyProvince>|null */
    private static ?array $legacy = null;

    private function __construct()
    {
    }

    /**
     * The 34 current units, ordered by code.
     *
     * @return list<Province>
     */
    public static function all(): array
    {
        return array_values(self::currentMap());
    }

    /**
     * Accepts "1", "01" or "001".
     */
    public static function find(string $code): ?Province
    {
        $key = self::normalizeCode($code);

        return $key === null ? null : (self::currentMap()[$key] ?? null);
    }

    /**
     * The 63 former units, ordered by code.
     *
     * @return list<LegacyProvince>
     */
    public static function legacy(): array
    {
        return array_values(self::legacyMap());
    }

    /**
     * Accepts "2", "02" or "002" (the form used in citizen ID numbers).
     */
    public static function findLegacy(string $code): ?LegacyProvince
    {
        $key = self::normalizeCode($code);

        return $key === null ? null : (self::legacyMap()[$key] ?? null);
    }

    /**
     * The current unit that a former province was merged into.
     */
    public static function successorOf(string $legacyCode): ?Province
    {
        return self::findLegacy($legacyCode)?->successor();
    }

    private static function normalizeCode(string $code): ?int
    {
        $code = trim($code);
        if (preg_match('/^\d{1,3}$/D', $code) !== 1) {
            return null;
        }

        $number = (int) $code;

        return $number >= 1 && $number <= 99 ? $number : null;
    }

    /**
     * @return array<int, Province>
     */
    private static function currentMap(): array
    {
        if (self::$current === null) {
            self::$current = [];
            foreach (self::CURRENT as $key => [$name, $type, $legacyCodes]) {
                $number = (int) $key;
                self::$current[$number] = new Province(sprintf('%02d', $number), $name, $type, $legacyCodes);
            }
        }

        return self::$current;
    }

    /**
     * @return array<int, LegacyProvince>
     */
    private static function legacyMap(): array
    {
        if (self::$legacy === null) {
            $successors = [];
            foreach (self::CURRENT as $key => $row) {
                foreach ($row[2] as $legacyCode) {
                    $successors[(int) $legacyCode] = sprintf('%02d', (int) $key);
                }
            }

            self::$legacy = [];
            foreach (self::LEGACY as $key => [$name, $type]) {
                $number = (int) $key;
                self::$legacy[$number] = new LegacyProvince(
                    sprintf('%02d', $number),
                    $name,
                    $type,
                    $successors[$number] ?? throw new \LogicException("Former province {$key} has no successor."),
                );
            }
        }

        return self::$legacy;
    }
}
