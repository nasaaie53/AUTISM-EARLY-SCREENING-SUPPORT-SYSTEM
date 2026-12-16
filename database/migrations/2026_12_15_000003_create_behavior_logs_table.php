<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('behavior_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->string('month_label'); // e.g. Jul, Aug, Sep, Oct, Nov, Dec
            $table->unsignedTinyInteger('communication_score'); // 0 - 100
            $table->unsignedTinyInteger('social_score');        // 0 - 100
            $table->unsignedTinyInteger('sensory_incidents');   // count of incidents
            $table->string('dominant_trigger')->nullable();     // Loud Noise, Routine Change, etc.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('behavior_logs');
    }
};
