# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.0] - 2026-12-27

### Added

- `TaxCode`: 10-digit check digit, 13-digit branch codes and the 12-digit
  personal identification number used as tax code since 2025-07-01.
- `CitizenId`: parsing of the 12-digit personal identification number
  (registration code, gender, birth year).
- `PhoneNumber`: mobile number normalization, E.164 output, conversion of
  retired 11-digit numbers and carrier lookup by allocated range.
- `NumberToWords` and `Vnd`: amounts in Vietnamese words with regional
  options, VND formatting, digit strings beyond `PHP_INT_MAX`.
- `Provinces`: the 34 province-level units in force since 2025-07-01 and the
  mapping from the 63 former units.
- Laravel integration: `vn_tax_code`, `vn_citizen_id`, `vn_phone` rules
  (objects and string aliases) with English and Vietnamese messages,
  `VietnamesePhone` cast, `@vndWords` and `@vnd` Blade directives.

[Unreleased]: https://github.com/thanhan92f1/laravel-vietnam-toolkit/compare/v0.1.0...HEAD
[0.1.0]: https://github.com/thanhan92f1/laravel-vietnam-toolkit/releases/tag/v0.1.0
