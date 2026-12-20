<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NoteController
{
    public function __invoke(Request $request, int $id)
    {
        $data = $request->validate(['body' => 'required|string|max:4000']);
        abort_unless(DB::table('clients')->where('id', $id)->exists(), 404);
        $noteId = DB::table('notes')->insertGetId([
            'client_id' => $id, 'manager_id' => $request->attributes->get('manager_id'), 'body' => $data['body'],
        ]);

        return response()->json(DB::table('notes')->find($noteId), 201);
    }
}
