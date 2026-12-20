<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('child_id')->constrained('child_profiles')->cascadeOnDelete();
            $table->foreignId('ngo_id')->constrained('users')->cascadeOnDelete();
            // restrict: a slot that has appointment history cannot be deleted
            $table->foreignId('slot_id')->constrained('availability_slots')->restrictOnDelete();
            $table->string('type', 30);                       // screening | consultation | follow_up
            $table->text('reason')->nullable();               // parent's reason / concerns
            $table->string('status', 20)->default('pending'); // pending | confirmed | declined | cancelled | completed
            $table->text('ngo_note')->nullable();             // NGO message when confirming/declining/completing
            $table->string('cancelled_by', 10)->nullable();   // parent | ngo
            $table->text('cancel_reason')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
