<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StageController
{
    public function __invoke(Request $request, int $id)
    {
        $data = $request->validate(['stage' => 'required|in:negotiation,won,lost', 'version' => 'required|integer|min:1']);

        return DB::transaction(function () use ($id, $data) {
            $deal = DB::table('deals')->where('id', $id)->lockForUpdate()->first() ?? abort(404);
            if ($deal->version !== (int) $data['version']) {
                return response()->json(['message' => 'Обновите карточку сделки', 'current' => $deal], 409);
            }
            $allowed = match ($deal->stage) {
                'new' => ['negotiation'],
                'negotiation' => ['won', 'lost'],
                default => [],
            };
            abort_unless(in_array($data['stage'], $allowed, true), 422, 'Недопустимый переход');
            DB::table('deals')->where('id', $id)->update([
                'stage' => $data['stage'],
                'version' => $deal->version + 1,
                'closed_at' => $data['stage'] === 'negotiation' ? null : DB::raw('CURRENT_TIMESTAMP'),
            ]);

            return response()->json(DB::table('deals')->find($id));
        });
    }
}
