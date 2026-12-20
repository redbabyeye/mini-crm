<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE INDEX deals_won_closed ON deals (closed_at) INCLUDE (amount) WHERE stage = 'won';
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP INDEX deals_won_closed');
    }
};
