<?php

require_once __DIR__.'/ApiCase.php';
final class ActivityTest extends ApiCase
{
    public function test_private_call_can_be_completed_only_by_its_owner(): void
    {
        $deal = $this->deal()->id;
        $date = now()->addDay()->toDateString();
        $response = $this->api('POST', 'activities', ['deal_id' => $deal, 'title' => 'Позвонить', 'due_date' => $date]);
        $this->assertSame(201, $response->getStatusCode());
        $id = $response->getData()->id;
        $item = $this->api('GET', 'activities')->getData()->data[0];
        $this->assertSame($date, $item->due_date);
        $this->assertSame("/api/deals/$deal", $item->deal_url);
        $this->assertSame(0, $this->api('GET', 'activities', [], 'ivan')->getData()->total);
        $path = "activities/$id";
        $this->assertSame(404, $this->api('GET', $path, [], 'ivan')->getStatusCode());
        $this->assertSame(404, $this->api('PATCH', "$path/complete", [], 'ivan')->getStatusCode());
        $this->assertNull($this->api('GET', $path)->getData()->completed_at);
        $done = $this->api('PATCH', "$path/complete")->getData();
        $this->assertNotNull($done->completed_at);
        $this->assertSame(0, $this->api('GET', 'activities')->getData()->total);
        $this->assertSame($done->completed_at, $this->api('GET', $path)->getData()->completed_at);
    }

    public function test_closed_deal_rejects_new_activities(): void
    {
        $id = $this->deal()->id;
        $this->api('PATCH', "deals/$id/stage", ['stage' => 'negotiation', 'version' => 1]);
        $this->api('PATCH', "deals/$id/stage", ['stage' => 'won', 'version' => 2]);
        $result = $this->api('POST', 'activities', ['deal_id' => $id, 'title' => 'Письмо', 'due_date' => '2030-01-01']);
        $this->assertSame(422, $result->getStatusCode());
    }
}
