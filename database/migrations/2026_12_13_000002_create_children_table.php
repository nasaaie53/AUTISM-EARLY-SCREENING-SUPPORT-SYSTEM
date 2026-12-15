<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('children')) {
            return;
        }

        Schema::create('children', function (Blueprint $table) {
            $table->id();

            // Lajur daripada modul Appointment Scheduling
            $table->foreignId('parent_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->text('notes')->nullable();

            // Lajur daripada modul Reporting & Analytics
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('support_level')->default('Level 1');
            $table->string('risk_status')->default('Stable');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        // children is shared by multiple modules; preserve it on rollback.
    }
};