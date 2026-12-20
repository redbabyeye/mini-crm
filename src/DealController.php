<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DealController
{
    public function index(Request $request)
    {
        $data = $request->validate(['stage' => 'sometimes|required|in:new,negotiation,won,lost']);

        return DB::table('deals')->where($data)->orderByDesc('id')->paginate(50);
    }

    public function show(int $id)
    {
        return response()->json($this->findDeal($id));
    }

    private function findDeal(int $id): object
    {
        return DB::table('deals')->where('id', $id)->firstOrFail();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|integer|min:1|exists:clients,id',
            'title' => 'required|string|max:150',
            'amount' => 'required|integer|min:1|max:999999999',
        ]);
        $data['manager_id'] = $request->attributes->get('manager_id');
        $id = DB::table('deals')->insertGetId($data);

        return response()->json($this->findDeal($id), 201);
    }
}
