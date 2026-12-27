<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Laravel;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use VietnamToolkit\Laravel\Casts\VietnamesePhone;
use VietnamToolkit\Tests\Laravel\Fixtures\Contact;

final class PhoneCastTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('contacts', static function (Blueprint $table): void {
            $table->increments('id');
            $table->string('phone')->nullable();
            $table->string('phone_e164')->nullable();
        });
    }

    public function testStoresNationalFormat(): void
    {
        $contact = new Contact(['phone' => '+84 912 345 678']);

        self::assertSame('0912345678', $contact->getAttributes()['phone']);
        self::assertSame('0912345678', $contact->phone);
    }

    public function testStoresE164Format(): void
    {
        $contact = new Contact(['phone_e164' => '0912.345.678']);

        self::assertSame('+84912345678', $contact->getAttributes()['phone_e164']);
    }

    public function testConvertsLegacyNumbers(): void
    {
        $contact = new Contact(['phone' => '01621234567', 'phone_e164' => '01621234567']);

        self::assertSame('0321234567', $contact->phone);
        self::assertSame('+84321234567', $contact->phone_e164);
    }

    public function testKeepsInvalidValuesUnchanged(): void
    {
        $contact = new Contact(['phone' => 'call me']);

        self::assertSame('call me', $contact->phone);
    }

    public function testNullStaysNull(): void
    {
        $contact = new Contact(['phone' => null]);

        self::assertNull($contact->phone);
    }

    public function testPersistsAndReloads(): void
    {
        $id = Contact::query()->create(['phone' => '84 98 123 4567'])->getKey();

        $fresh = Contact::query()->whereKey($id)->firstOrFail();

        self::assertSame('0981234567', $fresh->phone);
        self::assertSame(1, Contact::query()->where('phone', '0981234567')->count());
    }

    public function testRejectsUnknownFormat(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new VietnamesePhone('international');
    }

    public function testRejectsNonScalarValues(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Contact(['phone' => ['0912345678']]);
    }
}
