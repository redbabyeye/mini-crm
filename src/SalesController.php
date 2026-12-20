<?php

namespace App;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController
{
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'from' => 'required|date_format:Y-m-d',
            'to' => 'required|date_format:Y-m-d|after_or_equal:from',
        ]);
        $zone = new DateTimeZone('Europe/Moscow');
        $start = new DateTimeImmutable($data['from'], $zone);
        $end = (new DateTimeImmutable($data['to'], $zone))->modify('+1 day');
        $sales = DB::table('deals')->where('stage', 'won')
            ->where('closed_at', '>=', $start->format(DATE_ATOM))
            ->where('closed_at', '<', $end->format(DATE_ATOM))
            ->selectRaw('count(*) as count, coalesce(sum(amount),0) as total')->first();

        return response()->json($sales);
    }
}
