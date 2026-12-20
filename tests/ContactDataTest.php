<?php

use App\ContactData;
use PHPUnit\Framework\TestCase;

final class ContactDataTest extends TestCase
{
    public function test_email_is_normalized(): void
    {
        $this->assertSame(['email' => 'user@example.com'], ContactData::normalize(['email' => ' User@Example.Com ']));
    }

    public function test_unicode_email_keeps_phone_in_combined_update(): void
    {
        $phone = '+7 999 123-45-67';
        $this->assertSame(
            ['email' => 'имя@example.org', 'phone' => $phone],
            ContactData::normalize(['email' => 'Имя@example.org', 'phone' => $phone])
        );
    }

    public function test_phone_only_update_does_not_clear_email(): void
    {
        $phone = ['phone' => '+7 999 123-45-67'];
        $this->assertSame($phone, ContactData::normalize($phone));
    }
}
