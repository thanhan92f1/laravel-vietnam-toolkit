<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Laravel;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use VietnamToolkit\Laravel\Rules\CitizenId;
use VietnamToolkit\Laravel\Rules\Phone;
use VietnamToolkit\Laravel\Rules\TaxCode;
use VietnamToolkit\Phone\Carrier;

final class ValidationTest extends TestCase
{
    /**
     * @return iterable<string, array{mixed, string, bool}>
     */
    public static function stringRules(): iterable
    {
        yield 'tax code' => ['0100112437', 'vn_tax_code', true];
        yield 'branch tax code' => ['0100112437-001', 'vn_tax_code', true];
        yield 'bad check digit' => ['0100112436', 'vn_tax_code', false];
        yield 'personal id as tax code' => ['001090012345', 'vn_tax_code', true];
        yield 'personal id rejected' => ['001090012345', 'vn_tax_code:no_personal_id', false];
        yield 'company code with no_personal_id' => ['0100112437', 'vn_tax_code:no_personal_id', true];
        yield 'integer tax code' => [100112437, 'vn_tax_code', false];
        yield 'citizen id' => ['001090012345', 'vn_citizen_id', true];
        yield 'short citizen id' => ['00109001234', 'vn_citizen_id', false];
        yield 'phone' => ['+84 912 345 678', 'vn_phone', true];
        yield 'legacy phone' => ['01621234567', 'vn_phone', true];
        yield 'legacy phone rejected' => ['01621234567', 'vn_phone:no_legacy', false];
        yield 'not a phone' => ['hello', 'vn_phone', false];
        yield 'array value' => [['0912345678'], 'vn_phone', false];
        yield 'empty string is skipped' => ['', 'vn_phone', true];
        yield 'null with nullable' => [null, 'nullable|vn_tax_code', true];
    }

    #[DataProvider('stringRules')]
    public function testStringAliases(mixed $value, string $rule, bool $passes): void
    {
        $validator = Validator::make(['field' => $value], ['field' => $rule]);

        self::assertSame(!$passes, $validator->fails());
    }

    /**
     * @return iterable<string, array{mixed, ValidationRule, bool}>
     */
    public static function ruleObjects(): iterable
    {
        yield 'tax code' => ['0314409058', new TaxCode(), true];
        yield 'tax code invalid' => ['0314409059', new TaxCode(), false];
        yield 'tax code without personal id' => ['001090012345', TaxCode::withoutPersonalId(), false];
        yield 'citizen id' => ['079305000001', new CitizenId(), true];
        yield 'citizen id far future' => ['001999000001', new CitizenId(), false];
        yield 'citizen id non-string' => [1090012345, new CitizenId(), false];
        yield 'phone' => ['0981234567', new Phone(), true];
        yield 'phone legacy disallowed' => ['01621234567', new Phone(convertLegacy: false), false];
        yield 'phone carrier allowed' => ['0981234567', (new Phone())->carriers(Carrier::Viettel), true];
        yield 'phone carrier rejected' => ['0912345678', (new Phone())->carriers(Carrier::Viettel), false];
        yield 'phone one of carriers' => [
            '0912345678',
            (new Phone())->carriers(Carrier::Viettel, Carrier::Vinaphone),
            true,
        ];
    }

    #[DataProvider('ruleObjects')]
    public function testRuleObjects(mixed $value, ValidationRule $rule, bool $passes): void
    {
        $validator = Validator::make(['field' => $value], ['field' => [$rule]]);

        self::assertSame(!$passes, $validator->fails());
    }

    public function testCarrierFilterDoesNotMutateOriginalRule(): void
    {
        $rule = new Phone();
        $rule->carriers(Carrier::Viettel);

        self::assertFalse(Validator::make(['p' => '0912345678'], ['p' => [$rule]])->fails());
    }

    /**
     * @return iterable<string, array{string, string|ValidationRule, string, string}>
     */
    public static function messages(): iterable
    {
        yield 'tax code alias en' => [
            'en', 'vn_tax_code', 'not-a-code', 'The tax code field must be a valid Vietnamese tax code.',
        ];
        yield 'tax code rule en' => [
            'en', new TaxCode(), 'not-a-code', 'The tax code field must be a valid Vietnamese tax code.',
        ];
        yield 'tax code alias vi' => ['vi', 'vn_tax_code', 'x', 'Trường tax code phải là mã số thuế hợp lệ.'];
        yield 'tax code rule vi' => ['vi', new TaxCode(), 'x', 'Trường tax code phải là mã số thuế hợp lệ.'];
        yield 'citizen id alias vi' => [
            'vi', 'vn_citizen_id', 'x', 'Trường tax code phải là số định danh cá nhân 12 chữ số hợp lệ.',
        ];
        yield 'phone rule en' => [
            'en', new Phone(), 'x', 'The tax code field must be a valid Vietnamese mobile number.',
        ];
        yield 'phone alias vi' => [
            'vi', 'vn_phone', 'x', 'Trường tax code phải là số điện thoại di động Việt Nam hợp lệ.',
        ];
    }

    #[DataProvider('messages')]
    public function testMessagesAreTranslated(
        string $locale,
        string|ValidationRule $rule,
        string $value,
        string $message,
    ): void {
        $this->app?->setLocale($locale);

        $validator = Validator::make(['tax_code' => $value], ['tax_code' => [$rule]]);

        self::assertTrue($validator->fails());
        self::assertSame($message, $validator->errors()->first('tax_code'));
    }

    public function testLocaleIsResolvedAtValidationTime(): void
    {
        // Resolve the validator factory in one locale, validate in another.
        Validator::make([], []);
        $this->app?->setLocale('vi');

        $validator = Validator::make(['mst' => 'x'], ['mst' => 'vn_tax_code']);

        self::assertSame('Trường mst phải là mã số thuế hợp lệ.', $validator->errors()->first('mst'));
    }

    public function testApplicationMessagesTakePrecedence(): void
    {
        $validator = Validator::make(
            ['mst' => 'x'],
            ['mst' => 'vn_tax_code'],
            ['mst.vn_tax_code' => 'Please check :attribute.'],
        );

        self::assertSame('Please check mst.', $validator->errors()->first('mst'));
    }

    public function testCustomAttributeNamesAreUsed(): void
    {
        $validator = Validator::make(['mst' => 'x'], ['mst' => 'vn_tax_code'], [], ['mst' => 'MST']);

        self::assertSame('The MST field must be a valid Vietnamese tax code.', $validator->errors()->first('mst'));
    }
}
