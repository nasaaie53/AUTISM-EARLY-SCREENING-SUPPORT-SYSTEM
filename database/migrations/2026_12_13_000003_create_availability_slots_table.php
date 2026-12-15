<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availability_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ngo_id')->constrained('users')->cascadeOnDelete();
            $table->date('slot_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('mode', 20)->default('in_person'); // in_person | online
            $table->string('location')->nullable();
            $table->string('status', 20)->default('open');    // open | booked
            $table->timestamps();

            $table->unique(['ngo_id', 'slot_date', 'start_time']);
            $table->index(['slot_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availability_slots');
    }
};
