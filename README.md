# laravel-vietnam-toolkit

[![CI](https://github.com/thanhan92f1/laravel-vietnam-toolkit/actions/workflows/ci.yml/badge.svg)](https://github.com/thanhan92f1/laravel-vietnam-toolkit/actions/workflows/ci.yml)

Small, dependency-free PHP helpers for the data that almost every Vietnamese
application handles, plus optional Laravel integration:

* **Tax codes (MST)**: check digit, branch codes, and the 12-digit personal
  identification number used as a tax code since 1 July 2025.
* **Citizen IDs (CCCD)**: parse registration place, gender and birth year.
* **Mobile numbers**: normalize `+84` / `84` / `0` forms, convert retired
  11-digit numbers, look up the carrier by allocated range.
* **VND**: `1.234.567 ₫` formatting and amount in words for invoices
  ("Một trăm linh năm nghìn đồng").
* **Provinces**: the 34 province-level units in force since 1 July 2025, with
  official codes and a mapping from the 63 former provinces.

The core classes have no dependencies other than `ext-mbstring` and work in any
PHP 8.2+ project. The Laravel layer (rules, cast, Blade directives) is loaded
only when Laravel is present.

## Why

The same snippets get rewritten in every Vietnamese project, and many copies
are out of date:

* Phone-number regexes are copied around as gists and often still assume the
  pre-2018 11-digit numbers or miss ranges such as 055, 086 or 087
  (for example [this gist](https://gist.github.com/tungvn/2460c5ba947e5cbe6606c5e85249cf04)
  and [this one](https://gist.github.com/giautm/b7d333c2ca8c6c05105179c126162a93)).
  The 2018 renumbering is described by the
  [Ministry of Information and Communications](https://english.mic.gov.vn/vietnam-plans-to-truncate-11-digit-mobile-phone-numbers-197137219.htm).
* The MST check digit is documented and implemented elsewhere (for example in
  Python's [python-stdnum](https://sources.debian.org/src/python-stdnum/2.2-1/stdnum/vn/mst.py)),
  but there is no small, tested PHP implementation that also knows that
  individuals use their 12-digit personal identification number as tax code
  since 1 July 2025 (Circular 86/2024/TT-BTC, Article 38(2)).
* After the 2025 reorganization the country has 34 province-level units
  instead of 63. Address forms, reports and imports that hard-code the old list
  need both the new list and a mapping from old codes, which are still printed
  on existing documents and citizen IDs.
* Invoices must show the amount in words, and the rules for "linh"/"lẻ",
  "mốt", "tư" and "lăm" are easy to get subtly wrong.

## Installation

The package is not published on Packagist. Add the repository to your
`composer.json`, then require it:

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/thanhan92f1/laravel-vietnam-toolkit" }
]
```

```bash
composer require thanhan92f1/laravel-vietnam-toolkit:^0.1
```

Each GitHub release also has a source zip with a `SHA256SUMS` file.

Requirements: PHP 8.2, 8.3 or 8.4 with `mbstring`. The Laravel integration is
tested with Laravel 11 and 12 and is registered automatically by package
discovery.

## Usage

### Tax codes

```php
use VietnamToolkit\TaxCode\TaxCode;

TaxCode::isValid('0100112437');           // true
TaxCode::isValid('0100112437-001');       // true, branch (13 digits)
TaxCode::isValid('0100112436');           // false, wrong check digit
TaxCode::isValid('001090012345');         // true, personal ID used as tax code
TaxCode::isValid('001090012345', allowPersonalId: false); // false

$info = TaxCode::parse('0314409058002');
$info->type;        // TaxCodeType::Branch
$info->parent;      // "0314409058"
$info->branch;      // "002"
$info->formatted(); // "0314409058-002"

TaxCode::checkDigit('010011243');         // 7
```

The 10th digit is computed from the first nine with weights
31, 29, 23, 19, 17, 13, 7, 5, 3: `10 - (sum mod 11)`. A remainder of 0 would
need the value 10, so those prefixes are never issued and are rejected.

### Citizen IDs

```php
use VietnamToolkit\CitizenId\CitizenId;

$id = CitizenId::parse('079305000001');
$id->registrationCode;              // "079"
$id->gender;                        // Gender::Female
$id->birthYear;                     // 2005
$id->registrationProvince()?->name; // "Hồ Chí Minh" (one of the 63 former provinces)
$id->registrationProvince()?->successor()->name; // "Hồ Chí Minh"

CitizenId::isValid('001227000001'); // false while 2027 is in the future
```

### Mobile numbers

```php
use VietnamToolkit\Phone\PhoneNumber;

PhoneNumber::normalize('+84 (0) 912 345 678'); // "0912345678"
PhoneNumber::normalize('01621234567');         // "0321234567" (retired 11-digit form)
PhoneNumber::normalize('01621234567', convertLegacy: false); // null
PhoneNumber::toE164('0912.345.678');           // "+84912345678"
PhoneNumber::format('84912345678');            // "0912 345 678"
PhoneNumber::carrier('0871234567');            // Carrier::Itel
```

Carriers: Viettel, VinaPhone, MobiFone, Vietnamobile, Gmobile, iTel (087) and
Wintel (055, formerly Reddi).

### VND and amounts in words

```php
use VietnamToolkit\Money\NumberToWords;
use VietnamToolkit\Money\Vnd;
use VietnamToolkit\Money\WordsOptions;

Vnd::format(1234567);                 // "1.234.567 ₫"
Vnd::format(1234567, 'đ');            // "1.234.567 đ"
Vnd::format('12345678901234567890');  // digit strings beyond PHP_INT_MAX

NumberToWords::vnd(105000);           // "Một trăm linh năm nghìn đồng"
NumberToWords::convert(1001);         // "một nghìn không trăm linh một"
NumberToWords::convert(21);           // "hai mươi mốt"
NumberToWords::convert(-1500);        // "âm một nghìn năm trăm"
NumberToWords::convert('1000000000000000000'); // "một tỷ tỷ"

NumberToWords::convert(105000, WordsOptions::southern()); // "một trăm lẻ năm ngàn"
NumberToWords::convert(24, new WordsOptions(tu: true));   // "hai mươi tư"
NumberToWords::convert(25, new WordsOptions(lam: 'nhăm')); // "hai mươi nhăm"
NumberToWords::convert(21, new WordsOptions(mot: false));  // "hai mươi một"
NumberToWords::vnd(10000, suffix: 'đồng chẵn');           // "Mười nghìn đồng chẵn"
```

| Option | Default | Alternative |
| --- | --- | --- |
| `zeroTens` | `linh` (một trăm linh năm) | `lẻ` |
| `thousand` | `nghìn` | `ngàn` |
| `mot` | `true` (hai mươi mốt) | `false` (hai mươi một) |
| `tu` | `false` (hai mươi bốn) | `true` (hai mươi tư) |
| `lam` | `lăm` (hai mươi lăm) | `nhăm`; "mười lăm" is always "lăm" |

Integers and digit strings of any length are accepted. Above one billion the
word "tỷ" repeats (10^12 is "một nghìn tỷ", 10^18 is "một tỷ tỷ").

### Provinces

```php
use VietnamToolkit\Administrative\Provinces;

count(Provinces::all());              // 34
Provinces::find('79')?->fullName();   // "Thành phố Hồ Chí Minh"
Provinces::successorOf('74')?->name;  // "Hồ Chí Minh" (former Bình Dương)
Provinces::successorOf('02')?->name;  // "Tuyên Quang" (former Hà Giang)

foreach (Provinces::find('37')?->predecessors() ?? [] as $old) {
    echo $old->name;                  // Hà Nam, Nam Định, Ninh Bình
}

Provinces::legacy();                  // the 63 former units
```

### Laravel

Validation rules, as objects or string aliases:

```php
use VietnamToolkit\Laravel\Rules\CitizenId;
use VietnamToolkit\Laravel\Rules\Phone;
use VietnamToolkit\Laravel\Rules\TaxCode;
use VietnamToolkit\Phone\Carrier;

$request->validate([
    'tax_code'    => ['required', new TaxCode()],
    'company_mst' => ['required', TaxCode::withoutPersonalId()],
    'citizen_id'  => ['nullable', new CitizenId()],
    'phone'       => ['required', (new Phone())->carriers(Carrier::Viettel, Carrier::Vinaphone)],
]);

// or
$request->validate([
    'tax_code'    => 'required|vn_tax_code',
    'company_mst' => 'required|vn_tax_code:no_personal_id',
    'citizen_id'  => 'nullable|vn_citizen_id',
    'phone'       => 'required|vn_phone',          // vn_phone:no_legacy rejects 01xx numbers
]);
```

Messages ship in English and Vietnamese. Override them with
`validation.vn_tax_code` (and so on) in your own language files, or publish
the package files with
`php artisan vendor:publish --tag=vietnam-toolkit-lang`.

Store phone numbers in one canonical form with the cast:

```php
use VietnamToolkit\Laravel\Casts\VietnamesePhone;

protected function casts(): array
{
    return [
        'phone' => VietnamesePhone::class,                // "0912345678"
        'phone_intl' => VietnamesePhone::class . ':e164', // "+84912345678"
    ];
}
```

Invalid values are stored unchanged, so validate before saving.

Blade:

```blade
Số tiền bằng chữ: @vndWords($invoice->total)   {{-- Một trăm linh năm nghìn đồng --}}
Tổng cộng: @vnd($invoice->total)               {{-- 105.000 ₫ --}}
```

## Limitations

* **Structural checks only.** A valid tax code or citizen ID is well formed;
  it is not proof that it was issued or belongs to the person. Use the
  official lookup services for that.
* **Citizen IDs have no checksum.** Validation only rejects numbers with a
  non-digit, the wrong length or a birth year in the future. The first three
  digits are the province where the birth was registered (one of the 63
  former codes) or a country code for births registered abroad;
  `registrationProvince()` returns `null` for codes it does not know. Old
  9-digit identity card numbers (CMND) are not supported.
* **Carrier lookup is a hint.** Mobile number portability has been available
  since 2021, so the carrier is the one originally allocated the range.
  Fixed-line numbers are not handled.
* **Wards and communes are out of scope** for v0.1. Only province-level units
  are included; the 3,321 commune-level units of Decision 19/2025/QĐ-TTg may
  come later.
* Tax codes given as integers are rejected by the Laravel rules: codes
  starting with 0 lose their leading zero as numbers, so always keep them as
  strings.
* Laravel 11 no longer receives security fixes upstream. It is still tested
  here, but new projects should use Laravel 12.

## Data sources

All reference data was typed by hand from these documents and is covered by
tests that compare it with an independently typed copy:

* Resolution 202/2025/QH15 of the National Assembly on the reorganization of
  province-level administrative units (adopted 12 June 2025, local
  governments operating from 1 July 2025):
  [English text](https://english.luatvietnam.vn/co-cau-to-chuc/resolution-202-2025-qh15-reorganization-of-provincial-level-administrative-divisions-402728-d1.html).
* Decision 19/2025/QĐ-TTg on the list and codes of administrative units of
  Vietnam, Appendix I (34 province-level codes):
  [code table](https://thuviennhadat.vn/phap-luat/danh-muc-va-ma-so-34-tinh-thanh-viet-nam-tu-01-7-2025-690649.html),
  [news report](https://www.sggp.org.vn/ban-hanh-bang-danh-muc-va-ma-so-cua-34-tinh-thanh-moi-post802486.html).
* Former codes: Decision 124/2004/QĐ-TTg and amendments, which are also the
  codes in the first three digits of citizen ID numbers (Circular
  07/2016/TT-BCA, replaced by Circular 59/2021/TT-BCA).
* Citizen ID structure: Decree 137/2015/NĐ-CP, Article 13.
* Personal ID as tax code: Circular 86/2024/TT-BTC, Article 38(2), effective
  1 July 2025.
* Tax code structure: Circular 68/2003/TT-BTC; check digit as described in the
  sources linked in "Why".
* Mobile renumbering: Decision 798/QĐ-BTTTT (2018); current ranges from
  [Telephone numbers in Vietnam](https://en.wikipedia.org/wiki/Telephone_numbers_in_Vietnam).

If you find a mistake, please open an issue with a link to a primary source.

## Development

```bash
composer install
composer test
composer analyse   # PHPStan level 8
composer lint      # PSR-12
```

See [CONTRIBUTING.md](CONTRIBUTING.md). Security issues: see
[SECURITY.md](SECURITY.md).

## License

MIT, see [LICENSE](LICENSE).
