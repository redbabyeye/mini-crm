<?php

require_once __DIR__.'/ApiCase.php';
final class ClientTest extends ApiCase
{
    public function test_duplicate_returns_original_card(): void
    {
        $first = $this->api('POST', 'clients', $this->client());
        $this->assertSame(201, $first->getStatusCode(), $first->getContent());
        $id = $first->getData()->id;
        $again = $this->api('POST', 'clients', ['email' => ' MAIL@EXAMPLE.ORG '] + $this->client(), 'ivan');
        $this->assertSame(200, $again->getStatusCode());
        $this->assertSame($id, $again->getData()->id);
        $this->assertStringEndsWith('/clients/'.$id, $again->headers->get('Location'));
        $this->assertSame(1, $this->api('GET', 'clients')->getData()->total);
        $this->assertSame('Сосна', $this->api('GET', 'clients/'.$id)->getData()->company);
    }

    public function test_access_and_required_fields(): void
    {
        $this->assertSame(401, $this->api('GET', 'clients', [], 'unknown')->getStatusCode());
        $this->assertSame(422, $this->api('POST', 'clients', [])->getStatusCode());
    }
}
