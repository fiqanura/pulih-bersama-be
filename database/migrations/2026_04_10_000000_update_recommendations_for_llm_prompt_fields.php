<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('recommendations')) {
            return;
        }

        Schema::table('recommendations', function (Blueprint $table) {
            if (!Schema::hasColumn('recommendations', 'summary')) {
                $table->string('summary', 160)->nullable()->after('title');
            }

            if (!Schema::hasColumn('recommendations', 'thumbnail_url')) {
                $table->string('thumbnail_url')->nullable()->after('summary');
            }
        });

        // Make `link` nullable (MySQL only; SQLite for tests can ignore).
        $driver = DB::connection()->getDriverName();
        if (($driver === 'mysql' || $driver === 'mariadb') && Schema::hasColumn('recommendations', 'link')) {
            DB::statement('ALTER TABLE `recommendations` MODIFY `link` VARCHAR(255) NULL');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('recommendations')) {
            return;
        }

        // Revert `link` to NOT NULL where possible.
        $driver = DB::connection()->getDriverName();
        if (($driver === 'mysql' || $driver === 'mariadb') && Schema::hasColumn('recommendations', 'link')) {
            DB::statement('ALTER TABLE `recommendations` MODIFY `link` VARCHAR(255) NOT NULL');
        }

        Schema::table('recommendations', function (Blueprint $table) {
            if (Schema::hasColumn('recommendations', 'thumbnail_url')) {
                $table->dropColumn('thumbnail_url');
            }

            if (Schema::hasColumn('recommendations', 'summary')) {
                $table->dropColumn('summary');
            }
        });
    }
};
