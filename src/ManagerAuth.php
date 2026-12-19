<?php

namespace App;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagerAuth
{
    public function handle(Request $request, Closure $next)
    {
        $manager = DB::table('managers')->where('login', $request->getUser())->first();
        if (! $manager || ! password_verify((string) $request->getPassword(), $manager->password_hash)) {
            return response()->json(['message' => 'Нужен логин и пароль'], 401, ['WWW-Authenticate' => 'Basic realm="Mini CRM"']);
        }
        $request->attributes->set('manager_id', $manager->id);

        return $next($request);
    }
}
