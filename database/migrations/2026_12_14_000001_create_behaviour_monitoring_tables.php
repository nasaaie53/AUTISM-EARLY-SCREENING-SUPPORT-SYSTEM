<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create a shared Child table only when no earlier module has created it.
        if (! Schema::hasTable('children')) {
            Schema::create('children', function (Blueprint $table) {
                $table->id();
                $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
                $table->string('name', 150);
                $table->timestamps();
            });
        }

        Schema::create('behaviour_logs', function (Blueprint $table) {
            $table->id('logID');
            $table->string('logName', 100);
            $table->date('logDate');
            $table->time('logTime');
            $table->string('logType', 50); // Tantrum / Meltdown / Other
            $table->unsignedTinyInteger('moodRating'); // 1 (very low) to 5 (very good)
            $table->string('notes', 500)->nullable();
            $table->foreignId('parentID')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('childID');
            $table->foreign('childID')->references('id')->on('children')->cascadeOnDelete();
            $table->timestamps();
            $table->index(['childID', 'logDate']);
        });

        Schema::create('observation_logs', function (Blueprint $table) {
            $table->id('observationID');
            $table->string('developmentArea', 100);
            $table->string('observedBehaviour', 500);
            $table->string('environmentalAntecedent', 500)->nullable();
            $table->unsignedInteger('durationMinutes')->nullable();
            $table->string('intensityLevel', 30);
            $table->string('reaction', 500)->nullable();
            $table->json('evidenceFile')->nullable(); // supports multiple uploaded files
            $table->foreignId('logID')->constrained('behaviour_logs', 'logID')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('observation_logs');
        Schema::dropIfExists('behaviour_logs');
        // Do not drop children here: it is a shared entity used by other modules.
    }
};
