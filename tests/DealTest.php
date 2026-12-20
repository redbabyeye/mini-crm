<?php

use Illuminate\Support\Facades\DB;

require_once __DIR__.'/ApiCase.php';
final class DealTest extends ApiCase
{
    public function test_deal_belongs_to_authenticated_manager(): void
    {
        $client = $this->api('POST', 'clients', $this->client())->getData();
        $data = ['client_id' => $client->id, 'title' => 'Каталог', 'amount' => 46000, 'manager_id' => 999];
        $deal = $this->api('POST', 'deals', $data, 'ivan');
        $this->assertSame(201, $deal->getStatusCode(), $deal->getContent());
        $item = $deal->getData();
        $this->assertSame('new', $item->stage);
        $this->assertSame($client->id, $item->client_id);
        $this->assertSame(46000, $item->amount);
        $this->assertSame('ivan', DB::table('managers')->where('id', $item->manager_id)->value('login'));
        $this->assertSame($item->id, $this->api('GET', 'deals')->getData()->data[0]->id);
    }

    public function test_missing_deal_returns_not_found(): void
    {
        $this->assertSame(404, $this->api('GET', 'deals/0')->getStatusCode());
    }

    public function test_invalid_amount_is_rejected(): void
    {
        $client = $this->api('POST', 'clients', $this->client())->getData();
        foreach ([0, -1, 1.5, 1000000000] as $amount) {
            $r = $this->api('POST', 'deals', ['client_id' => $client->id, 'title' => 'Каталог', 'amount' => $amount]);
            $this->assertSame(422, $r->getStatusCode());
        }
        $this->assertSame(0, $this->api('GET', 'deals')->getData()->total);
    }
}
