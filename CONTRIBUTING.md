# Contributing

Thanks for taking the time to help.

## Ground rules

* Open an issue before large changes so the direction can be agreed first.
* Every behaviour change needs a test.
* Reference data (provinces, phone prefixes, codes) must cite a primary or
  official source in the pull request description. Please do not copy data
  from other libraries.

## Local checks

```bash
composer install
composer test      # PHPUnit
composer analyse   # PHPStan, level 8
composer lint      # PHP_CodeSniffer, PSR-12
```

CI runs the same commands on PHP 8.2, 8.3 and 8.4 against Laravel 11 and 12.

## Commit style

Short imperative subject line (`Add Gmobile prefix 059`), body explaining the
why when it is not obvious.
