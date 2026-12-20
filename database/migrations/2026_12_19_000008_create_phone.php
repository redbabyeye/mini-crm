<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
ALTER TABLE clients ADD COLUMN phone varchar(32);
SQL);
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE clients DROP COLUMN phone');
    }
};
