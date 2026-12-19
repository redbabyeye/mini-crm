<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE managers (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    login text NOT NULL UNIQUE,
    password_hash text NOT NULL
);
CREATE TABLE clients (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    company varchar(150) NOT NULL,
    name varchar(120) NOT NULL,
    email varchar(254) NOT NULL UNIQUE CHECK (email = lower(email))
);
SQL);
        foreach (['anna', 'ivan'] as $login) {
            $password = env(strtoupper($login).'_PASSWORD');
            if (! $password && app()->environment('testing')) {
                $password = 'test-password';
            }
            if (! $password) {
                throw new RuntimeException("Set password for $login");
            }
            DB::table('managers')->insert(['login' => $login, 'password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        }
    }

    public function down(): void
    {
        DB::statement('DROP TABLE clients');
        DB::statement('DROP TABLE managers');
    }
};
