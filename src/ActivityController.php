<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityController
{
    private function mine(Request $request)
    {
        return DB::table('activities')->where('manager_id', $request->attributes->get('manager_id'));
    }

    public function index(Request $request)
    {
        return $this->mine($request)->whereNull('completed_at')
            ->selectRaw("*, '/api/deals/' || deal_id AS deal_url")
            ->orderBy('due_date')->orderBy('id')->paginate(50);
    }

    public function show(Request $request, int $id)
    {
        return response()->json($this->mine($request)->find($id) ?? abort(404));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'deal_id' => 'required|integer|min:1',
            'title' => 'required|string|max:150',
            'due_date' => 'required|date_format:Y-m-d',
        ]);
        $data['manager_id'] = $request->attributes->get('manager_id');

        return DB::transaction(function () use ($request, $data) {
            $deal = DB::table('deals')->lockForUpdate()->find($data['deal_id']) ?? abort(404);
            abort_if($deal->closed_at !== null, 422, 'Сделка закрыта');
            $id = DB::table('activities')->insertGetId($data);

            return $this->show($request, $id)->setStatusCode(201);
        });
    }

    public function complete(Request $request, int $id)
    {
        $this->mine($request)->where('id', $id)->whereNull('completed_at')
            ->update(['completed_at' => DB::raw('CURRENT_TIMESTAMP')]);

        return $this->show($request, $id);
    }
}
