<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Laravel;

use Illuminate\Support\Facades\Blade;

final class BladeDirectiveTest extends TestCase
{
    public function testVndWordsDirective(): void
    {
        self::assertSame('Một trăm linh năm nghìn đồng', Blade::render('@vndWords(105000)'));
        self::assertSame('Âm năm đồng', Blade::render('@vndWords($amount)', ['amount' => '-5']));
    }

    public function testVndDirective(): void
    {
        self::assertSame('1.234.567 ₫', Blade::render('@vnd($amount)', ['amount' => 1234567]));
        self::assertSame('1.234.567 đ', Blade::render("@vnd(\$amount, 'đ')", ['amount' => 1234567]));
    }

    public function testDirectiveOutputIsEscaped(): void
    {
        self::assertSame('1.000 &lt;b&gt;', Blade::render("@vnd(1000, '<b>')"));
    }
}
