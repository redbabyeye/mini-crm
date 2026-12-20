<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController
{
    public function index(Request $request)
    {
        $data = $request->validate(['q' => 'nullable|string|max:254']);
        $query = DB::table('clients');
        $term = trim($data['q'] ?? '');
        if ($term !== '') {
            $query->whereRaw('strpos(lower(company), lower(?)) > 0 OR strpos(email, lower(?)) > 0', [$term, $term]);
        }

        return $query->orderBy('id')->paginate(50)->withQueryString();
    }

    public function show(int $id)
    {
        $client = DB::table('clients')->find($id) ?? abort(404);
        $client->notes = DB::table('notes')->join('managers', 'managers.id', '=', 'notes.manager_id')
            ->where('client_id', $id)->orderByDesc('notes.created_at')->orderByDesc('notes.id')
            ->get(['notes.id', 'body', 'created_at', 'login as author']);

        return response()->json($client);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['company' => 'required|string|max:150', 'name' => 'required|string|max:120', 'email' => 'required|string|email:rfc|max:254']);
        $data['email'] = mb_strtolower(trim($data['email']));
        $created = DB::table('clients')->insertOrIgnore($data);
        $client = DB::table('clients')->where('email', $data['email'])->first();

        return response()->json($client, $created ? 201 : 200)->header('Location', url('/api/clients/'.$client->id));
    }
}
