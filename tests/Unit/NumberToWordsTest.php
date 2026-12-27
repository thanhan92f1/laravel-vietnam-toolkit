<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VietnamToolkit\Money\NumberToWords;
use VietnamToolkit\Money\WordsOptions;

final class NumberToWordsTest extends TestCase
{
    /**
     * @return iterable<string, array{int|string, string}>
     */
    public static function defaults(): iterable
    {
        $cases = [
            [0, 'không'],
            [1, 'một'],
            [5, 'năm'],
            [10, 'mười'],
            [11, 'mười một'],
            [14, 'mười bốn'],
            [15, 'mười lăm'],
            [20, 'hai mươi'],
            [21, 'hai mươi mốt'],
            [24, 'hai mươi bốn'],
            [25, 'hai mươi lăm'],
            [55, 'năm mươi lăm'],
            [99, 'chín mươi chín'],
            [100, 'một trăm'],
            [101, 'một trăm linh một'],
            [104, 'một trăm linh bốn'],
            [105, 'một trăm linh năm'],
            [110, 'một trăm mười'],
            [111, 'một trăm mười một'],
            [115, 'một trăm mười lăm'],
            [121, 'một trăm hai mươi mốt'],
            [1000, 'một nghìn'],
            [1001, 'một nghìn không trăm linh một'],
            [1010, 'một nghìn không trăm mười'],
            [1015, 'một nghìn không trăm mười lăm'],
            [1100, 'một nghìn một trăm'],
            [10000, 'mười nghìn'],
            [15000, 'mười lăm nghìn'],
            [21000, 'hai mươi mốt nghìn'],
            [105000, 'một trăm linh năm nghìn'],
            [1000000, 'một triệu'],
            [1000005, 'một triệu không trăm linh năm'],
            [1005000, 'một triệu không trăm linh năm nghìn'],
            [1234567, 'một triệu hai trăm ba mươi bốn nghìn năm trăm sáu mươi bảy'],
            [1000000000, 'một tỷ'],
            [1000000005, 'một tỷ không trăm linh năm'],
            [1000001000, 'một tỷ không trăm linh một nghìn'],
            [2500000000, 'hai tỷ năm trăm triệu'],
            [1000000000000, 'một nghìn tỷ'],
            [1001000000000, 'một nghìn không trăm linh một tỷ'],
            [1000000000000000, 'một triệu tỷ'],
            ['1000000000000000000', 'một tỷ tỷ'],
            [
                PHP_INT_MAX,
                'chín tỷ hai trăm hai mươi ba triệu ba trăm bảy mươi hai nghìn không trăm ba mươi sáu tỷ '
                . 'tám trăm năm mươi bốn triệu bảy trăm bảy mươi lăm nghìn tám trăm linh bảy',
            ],
            ['12000000000000000000000', 'mười hai nghìn tỷ tỷ'],
            [-1500, 'âm một nghìn năm trăm'],
            ['-0', 'không'],
            ['000', 'không'],
            ['00105', 'một trăm linh năm'],
            [' 42 ', 'bốn mươi hai'],
        ];

        foreach ($cases as [$number, $words]) {
            yield (string) $number => [$number, $words];
        }
    }

    #[DataProvider('defaults')]
    public function testSpellsWithDefaults(int|string $number, string $expected): void
    {
        self::assertSame($expected, NumberToWords::convert($number));
    }

    public function testLeOption(): void
    {
        $options = new WordsOptions(zeroTens: 'lẻ');

        self::assertSame('một trăm lẻ năm', NumberToWords::convert(105, $options));
        self::assertSame('một nghìn không trăm lẻ một', NumberToWords::convert(1001, $options));
    }

    public function testNganOption(): void
    {
        $options = new WordsOptions(thousand: 'ngàn');

        self::assertSame('một ngàn', NumberToWords::convert(1000, $options));
        self::assertSame('một ngàn tỷ', NumberToWords::convert(1000000000000, $options));
    }

    public function testSouthernPreset(): void
    {
        self::assertSame('một trăm lẻ năm ngàn', NumberToWords::convert(105000, WordsOptions::southern()));
    }

    public function testMotOption(): void
    {
        $options = new WordsOptions(mot: false);

        self::assertSame('hai mươi một', NumberToWords::convert(21, $options));
        self::assertSame('mười một', NumberToWords::convert(11, $options));
        self::assertSame('mười một', NumberToWords::convert(11));
    }

    public function testTuOption(): void
    {
        $options = new WordsOptions(tu: true);

        self::assertSame('hai mươi tư', NumberToWords::convert(24, $options));
        self::assertSame('mười bốn', NumberToWords::convert(14, $options));
        self::assertSame('một trăm linh bốn', NumberToWords::convert(104, $options));
        self::assertSame('bốn', NumberToWords::convert(4, $options));
    }

    public function testNhamOption(): void
    {
        $options = new WordsOptions(lam: 'nhăm');

        self::assertSame('hai mươi nhăm', NumberToWords::convert(25, $options));
        self::assertSame('mười lăm', NumberToWords::convert(15, $options));
        self::assertSame('một trăm linh năm', NumberToWords::convert(105, $options));
    }

    public function testInvoiceStyle(): void
    {
        self::assertSame('Một trăm linh năm nghìn đồng', NumberToWords::vnd(105000));
        self::assertSame('Không đồng', NumberToWords::vnd(0));
        self::assertSame('Âm năm đồng', NumberToWords::vnd(-5));
        self::assertSame('Một trăm', NumberToWords::vnd(100, suffix: ''));
        self::assertSame('Mười nghìn đồng chẵn', NumberToWords::vnd(10000, suffix: 'đồng chẵn'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidInput(): iterable
    {
        yield 'empty' => [''];
        yield 'decimal' => ['1.5'];
        yield 'thousands separator' => ['1,000'];
        yield 'letters' => ['12a'];
        yield 'plus sign' => ['+5'];
        yield 'only minus' => ['-'];
    }

    #[DataProvider('invalidInput')]
    public function testRejectsNonIntegers(string $input): void
    {
        $this->expectException(\InvalidArgumentException::class);
        NumberToWords::convert($input);
    }

    public function testRejectsUnknownOptions(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new WordsOptions(zeroTens: 'lẽ');
    }
}
