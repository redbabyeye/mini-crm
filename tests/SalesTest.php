<?php

use Illuminate\Support\Facades\DB;

require_once __DIR__.'/ApiCase.php';
final class SalesTest extends ApiCase
{
    public function test_report_includes_only_wins_in_moscow_calendar_month(): void
    {
        $deal = $this->deal();
        foreach ([
            ['won', 65000, '06-01 00:00'],
            ['won', 14000, '06-30 23:59:59.999'],
            ['lost', 51000, '06-02 12:00'],
            ['won', 100, '07-01 00:00'],
            ['won', 200, '05-31 23:59'],
        ] as [$stage,$amount,$time]) {
            DB::table('deals')->insert([
                'client_id' => $deal->client_id, 'manager_id' => $deal->manager_id, 'title' => 'Заказ',
                'stage' => $stage, 'amount' => $amount, 'closed_at' => "2026-$time+03",
            ]);
        }
        $this->assertEquals((object) ['count' => 2, 'total' => 79000], $this->api('GET', 'sales?from=2026-06-01&to=2026-06-30')->getData());
        $this->assertSame(0, $this->api('GET', 'sales?from=2026-02-01&to=2026-02-01')->getData()->total);
        $this->assertSame(422, $this->api('GET', 'sales?from=2026-07-01&to=2026-06-30')->getStatusCode());
    }
}
