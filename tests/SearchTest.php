<?php

require_once __DIR__.'/ApiCase.php';
final class SearchTest extends ApiCase
{
    public function test_partial_search_and_reset(): void
    {
        $this->api('POST', 'clients', ['company' => 'Бюро Сосна'] + $this->client());
        $this->api('POST', 'clients', ['company' => 'Лето', 'email' => 'summer@example.com'] + $this->client());
        foreach (['сос' => 'Бюро Сосна', 'UMMER@' => 'Лето'] as $term => $company) {
            $rows = $this->api('GET', 'clients?q='.urlencode($term))->getData()->data;
            $this->assertSame([$company], array_column($rows, 'company'));
        }
        foreach (['missing', '%25', '_'] as $term) {
            $this->assertSame(0, $this->api('GET', 'clients?q='.$term)->getData()->total);
        }
        $this->assertSame(2, $this->api('GET', 'clients?q=')->getData()->total);
    }
}
