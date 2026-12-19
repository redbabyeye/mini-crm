<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE deals (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    client_id bigint NOT NULL REFERENCES clients(id),
    manager_id bigint NOT NULL REFERENCES managers(id),
    title varchar(150) NOT NULL,
    amount integer NOT NULL CHECK (amount BETWEEN 1 AND 999999999),
    stage text NOT NULL DEFAULT 'new' CHECK (stage IN ('new','negotiation','won','lost')),
    version integer NOT NULL DEFAULT 1,
    closed_at timestamptz,
    CHECK ((stage IN ('won','lost')) = (closed_at IS NOT NULL))
);
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE deals');
    }
};
