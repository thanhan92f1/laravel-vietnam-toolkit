<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VietnamToolkit\Money\Vnd;

final class VndTest extends TestCase
{
    /**
     * @return iterable<string, array{int|string, string}>
     */
    public static function amounts(): iterable
    {
        yield 'zero' => [0, '0 ₫'];
        yield 'below thousand' => [999, '999 ₫'];
        yield 'thousand' => [1000, '1.000 ₫'];
        yield 'million' => [1234567, '1.234.567 ₫'];
        yield 'negative' => [-1234, '-1.234 ₫'];
        yield 'negative zero string' => ['-0', '0 ₫'];
        yield 'leading zeros' => ['0001000', '1.000 ₫'];
        yield 'beyond int' => ['12345678901234567890', '12.345.678.901.234.567.890 ₫'];
        yield 'int min' => [PHP_INT_MIN, '-9.223.372.036.854.775.808 ₫'];
    }

    #[DataProvider('amounts')]
    public function testFormats(int|string $amount, string $expected): void
    {
        self::assertSame($expected, Vnd::format($amount));
    }

    public function testCustomSymbolAndSeparator(): void
    {
        self::assertSame('1.500.000 đ', Vnd::format(1500000, 'đ'));
        self::assertSame('1,500,000 VND', Vnd::format(1500000, 'VND', ','));
        self::assertSame('1500000', Vnd::format(1500000, '', ''));
        self::assertSame("1\u{202F}500\u{202F}000", Vnd::format(1500000, '', "\u{202F}"));
    }

    public function testWordsShorthand(): void
    {
        self::assertSame('Một trăm linh năm nghìn đồng', Vnd::words(105000));
    }

    public function testRejectsDecimals(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Vnd::format('1.5');
    }
}
