<?php

require_once __DIR__.'/ApiCase.php';
final class ContactTest extends ApiCase
{
    public function test_edit_keeps_deals_and_rejects_duplicate_without_changing_phone(): void
    {
        $deal = $this->deal();
        $path = 'clients/'.$deal->client_id;
        $data = ['phone' => '+7 999 123-45-67', 'email' => 'new@example.com'];
        $saved = $this->api('PATCH', $path, $data + ['company' => 'Подмена'])->getData();
        $this->assertSame('Сосна', $saved->company);
        $this->assertSame($data['email'], $saved->email);
        $this->assertSame($deal->client_id, $this->api('GET', 'deals/'.$deal->id)->getData()->client_id);
        $this->api('POST', 'clients', $this->client());
        $duplicate = ['email' => ' MAIL@example.org ', 'phone' => '123456789'];
        $this->assertSame(409, $this->api('PATCH', $path, $duplicate)->getStatusCode());
        $this->assertEquals($saved, $this->api('GET', $path)->getData());
        $this->assertSame($data['phone'], $saved->phone);
        $this->assertSame(422, $this->api('PATCH', $path, ['phone' => 'не телефон'])->getStatusCode());
    }
}
