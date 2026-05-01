<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        $this->ensureUniqueIndex('users', 'email', 'users_email_unique');
        $this->ensureUniqueIndex('users', 'phone', 'users_phone_unique');
    }

    public function down(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        $this->dropUniqueIndexIfExists('users', 'users_phone_unique', 'phone');
        $this->dropUniqueIndexIfExists('users', 'users_email_unique', 'email');
    }

    private function ensureUniqueIndex(string $table, string $column, string $indexName): void
    {
        if (!Schema::hasColumn($table, $column)) {
            return;
        }

        if ($this->hasUniqueIndexOnColumn($table, $column)) {
            return;
        }

        $duplicates = DB::table($table)
            ->select($column, DB::raw('COUNT(*) as duplicate_count'))
            ->whereNotNull($column)
            ->groupBy($column)
            ->having('duplicate_count', '>', 1)
            ->limit(5)
            ->get();

        if ($duplicates->isNotEmpty()) {
            $examples = $duplicates->map(fn ($row) => (string) $row->{$column})->implode(', ');
            throw new RuntimeException(
                "Cannot add UNIQUE index {$indexName} on {$table}.{$column}: duplicate values exist. Examples: {$examples}"
            );
        }

        Schema::table($table, function (Blueprint $blueprint) use ($column, $indexName) {
            $blueprint->unique($column, $indexName);
        });
    }

    private function dropUniqueIndexIfExists(string $table, string $indexName, string $column): void
    {
        if (!Schema::hasColumn($table, $column)) {
            return;
        }

        if (!$this->hasIndexNamed($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
            $blueprint->dropUnique($indexName);
        });
    }

    private function hasUniqueIndexOnColumn(string $table, string $column): bool
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            /** @var array<int, object{Key_name:string, Column_name:string, Non_unique:int}> $rows */
            $rows = DB::select("SHOW INDEX FROM `{$table}`");

            foreach ($rows as $row) {
                if ((int) $row->Non_unique === 0 && $row->Column_name === $column) {
                    return true;
                }
            }

            return false;
        }

        if ($driver === 'sqlite') {
            $indexRows = DB::select("PRAGMA index_list('{$table}')");

            foreach ($indexRows as $indexRow) {
                $isUnique = isset($indexRow->unique) ? (int) $indexRow->unique === 1 : false;
                $indexName = $indexRow->name ?? null;

                if (!$isUnique || !$indexName) {
                    continue;
                }

                $infoRows = DB::select("PRAGMA index_info('{$indexName}')");
                foreach ($infoRows as $infoRow) {
                    if (($infoRow->name ?? null) === $column) {
                        return true;
                    }
                }
            }

            return false;
        }

        // Fallback for other drivers: best effort by index name lookup.
        return $this->hasIndexNamed($table, "{$table}_{$column}_unique") || $this->hasIndexNamed($table, "{$column}_unique");
    }

    private function hasIndexNamed(string $table, string $indexName): bool
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            $rows = DB::select("SHOW INDEX FROM `{$table}`");
            foreach ($rows as $row) {
                if (($row->Key_name ?? null) === $indexName) {
                    return true;
                }
            }

            return false;
        }

        if ($driver === 'sqlite') {
            $rows = DB::select("PRAGMA index_list('{$table}')");
            foreach ($rows as $row) {
                if (($row->name ?? null) === $indexName) {
                    return true;
                }
            }

            return false;
        }

        try {
            $rows = DB::select(
                'SELECT indexname FROM pg_indexes WHERE tablename = ? AND indexname = ?',
                [$table, $indexName]
            );

            return count($rows) > 0;
        } catch (Throwable) {
            return false;
        }
    }
};
