<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('screening_code', 30)->unique();
            $table->string('child_name', 120);
            $table->string('my_kid_no', 30)->nullable();
            $table->unsignedTinyInteger('child_age_months')->default(24);
            $table->string('gender', 20)->default('Male');
            $table->unsignedTinyInteger('total_score');
            $table->string('risk_level', 30); // Low Risk, Medium Risk, High Risk
            $table->text('developmental_notes')->nullable();
            $table->timestamp('screening_date');
            $table->timestamps();
        });

        Schema::create('screening_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_id')->constrained('screenings')->cascadeOnDelete();
            $table->unsignedTinyInteger('question_number');
            $table->string('answer', 10); // yes / no
            $table->boolean('risk_response')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screening_answers');
        Schema::dropIfExists('screenings');
    }
};
