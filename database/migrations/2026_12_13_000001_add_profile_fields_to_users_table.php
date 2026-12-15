<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the columns the appointment module needs to the existing users table.
 * Every column is checked first, so this is safe even if a teammate already added one (e.g. "role" or "phone").
 */
return new class extends Migration
{
    private array $columns = ['role', 'phone', 'organization', 'specialization', 'bio'];

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('parent');      // parent | ngo
            }
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable();
            }
            if (! Schema::hasColumn('users', 'organization')) {
                $table->string('organization')->nullable();         // NGO only
            }
            if (! Schema::hasColumn('users', 'specialization')) {
                $table->string('specialization')->nullable();       // NGO only
            }
            if (! Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable();                    // NGO only
            }
        });
    }

    public function down(): void
    {
        foreach ($this->columns as $column) {
            if (Schema::hasColumn('users', $column)) {
                Schema::table('users', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
