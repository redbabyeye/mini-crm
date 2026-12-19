<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE activities (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    manager_id bigint NOT NULL REFERENCES managers(id),
    deal_id bigint NOT NULL REFERENCES deals(id),
    title varchar(150) NOT NULL,
    due_date date NOT NULL,
    completed_at timestamptz
);
CREATE INDEX activities_open ON activities(manager_id, due_date, id) WHERE completed_at IS NULL;
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE activities');
    }
};
