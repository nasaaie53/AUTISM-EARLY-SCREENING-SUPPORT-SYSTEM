<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Convert the legacy Behaviour Monitoring children table to the shared
     * children schema without changing existing child IDs or deleting data.
     */
    public function up(): void
    {
        if (! Schema::hasTable('children')) {
            return;
        }

        $legacyChildrenTable = Schema::hasColumn('children', 'childID');

        if ($legacyChildrenTable) {
            // Drop the legacy parent FK before renaming parentID.
            $this->dropForeignKeyForColumn('children', 'parentID');

            // The Behaviour Monitoring FK points to children.childID.
            // Drop it before renaming the referenced primary-key column.
            if (Schema::hasTable('behaviour_logs') && Schema::hasColumn('behaviour_logs', 'childID')) {
                $this->dropForeignKeyForColumn('behaviour_logs', 'childID');
            }

            Schema::table('children', function (Blueprint $table) {
                if (Schema::hasColumn('children', 'childID')) {
                    $table->renameColumn('childID', 'id');
                }
                if (Schema::hasColumn('children', 'parentID')) {
                    $table->renameColumn('parentID', 'parent_id');
                }
                if (Schema::hasColumn('children', 'childName')) {
                    $table->renameColumn('childName', 'name');
                }
            });

            // Restore both relationships using the new shared key names.
            Schema::table('children', function (Blueprint $table) {
                $table->foreign('parent_id', 'children_parent_id_foreign')
                    ->references('id')->on('users')->cascadeOnDelete();
            });

            if (Schema::hasTable('behaviour_logs') && Schema::hasColumn('behaviour_logs', 'childID')) {
                Schema::table('behaviour_logs', function (Blueprint $table) {
                    $table->foreign('childID', 'behaviour_logs_childID_shared_foreign')
                        ->references('id')->on('children')->cascadeOnDelete();
                });
            }
        }

        $columns = [
            'date_of_birth' => fn (Blueprint $table) => $table->date('date_of_birth')->nullable(),
            'gender' => fn (Blueprint $table) => $table->string('gender')->nullable(),
            'notes' => fn (Blueprint $table) => $table->text('notes')->nullable(),
            'age' => fn (Blueprint $table) => $table->unsignedTinyInteger('age')->nullable(),
            'guardian_name' => fn (Blueprint $table) => $table->string('guardian_name')->nullable(),
            'support_level' => fn (Blueprint $table) => $table->string('support_level')->default('Level 1'),
            'risk_status' => fn (Blueprint $table) => $table->string('risk_status')->default('Stable'),
        ];

        foreach ($columns as $column => $definition) {
            if (! Schema::hasColumn('children', $column)) {
                Schema::table('children', $definition);
            }
        }
    }

    /** Drop an existing MySQL FK by its actual name, not an assumed name. */
    private function dropForeignKeyForColumn(string $table, string $column): void
    {
        if (DB::getDriverName() !== 'mysql') {
            Schema::table($table, function (Blueprint $blueprint) use ($column) {
                $blueprint->dropForeign([$column]);
            });

            return;
        }

        $constraints = DB::select(
            'SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
             AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL',
            [$table, $column]
        );

        foreach ($constraints as $constraint) {
            $name = str_replace('`', '``', $constraint->CONSTRAINT_NAME);
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$name}`");
        }
    }

    public function down(): void
    {
        // Intentionally preserve shared child data and its standardized schema.
    }
};
