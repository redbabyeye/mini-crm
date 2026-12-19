<?php

require_once __DIR__.'/ApiCase.php';
final class StageTest extends ApiCase
{
    public function test_deal_moves_between_columns_and_cannot_reopen(): void
    {
        $id = $this->deal()->id;
        $path = "deals/$id/stage";
        $this->assertSame(422, $this->api('PATCH', $path, ['stage' => 'won', 'version' => 1])->getStatusCode());
        $next = $this->api('PATCH', $path, ['stage' => 'negotiation', 'version' => 1])->getData();
        $this->assertSame(2, $next->version);
        $this->assertNull($next->closed_at);
        $won = $this->api('PATCH', $path, ['stage' => 'won', 'version' => 2])->getData();
        $this->assertNotNull($won->closed_at);
        foreach (['new', 'negotiation', 'won', 'lost'] as $stage) {
            $ids = array_column($this->api('GET', "deals?stage=$stage")->getData()->data, 'id');
            $this->assertSame($stage === 'won', in_array($id, $ids, true));
        }
        $this->assertSame(422, $this->api('PATCH', $path, ['stage' => 'negotiation', 'version' => 3])->getStatusCode());
    }

    public function test_second_manager_cannot_overwrite_a_closed_deal(): void
    {
        $id = $this->deal()->id;
        $path = "deals/$id/stage";
        $this->api('PATCH', $path, ['stage' => 'negotiation', 'version' => 1]);
        $this->api('PATCH', $path, ['stage' => 'lost', 'version' => 2]);
        $stale = $this->api('PATCH', $path, ['stage' => 'won', 'version' => 2], 'ivan');
        $this->assertSame(409, $stale->getStatusCode());
        $this->assertSame(3, $stale->getData()->current->version);
        $this->assertSame('lost', $this->api('GET', "deals/$id")->getData()->stage);
    }
}
