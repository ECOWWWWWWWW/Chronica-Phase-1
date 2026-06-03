<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('lessons')
            ->where('status', 'rejected')
            ->update(['status' => 'returned']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE lessons MODIFY status ENUM('draft','pending','approved','returned','archived') NOT NULL DEFAULT 'draft'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE lessons MODIFY status ENUM('draft','pending','approved','rejected','returned','archived') NOT NULL DEFAULT 'draft'");
        }
    }
};
