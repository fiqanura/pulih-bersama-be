<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('recommendations') || !Schema::hasColumn('recommendations', 'summary')) {
            return;
        }

        $driver = DB::getDriverName();

        // Prefer raw SQL for MySQL to avoid requiring doctrine/dbal for column changes.
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE recommendations MODIFY summary TEXT NULL');
            return;
        }

        // Best-effort for other drivers.
        try {
            Schema::table('recommendations', function (Blueprint $table) {
                $table->text('summary')->nullable()->change();
            });
        } catch (Throwable $e) {
            // No-op: some drivers (e.g. sqlite) may not support change() without extra tooling.
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('recommendations') || !Schema::hasColumn('recommendations', 'summary')) {
            return;
        }

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE recommendations MODIFY summary VARCHAR(160) NULL');
            return;
        }

        try {
            Schema::table('recommendations', function (Blueprint $table) {
                $table->string('summary', 160)->nullable()->change();
            });
        } catch (Throwable $e) {
            // No-op
        }
    }
};
