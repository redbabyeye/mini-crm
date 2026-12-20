<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE notes (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    client_id bigint NOT NULL REFERENCES clients(id),
    manager_id bigint NOT NULL REFERENCES managers(id),
    body text NOT NULL,
    created_at timestamptz NOT NULL DEFAULT current_timestamp
);
CREATE INDEX notes_by_client ON notes (client_id, created_at DESC, id DESC);
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE notes');
    }
};
