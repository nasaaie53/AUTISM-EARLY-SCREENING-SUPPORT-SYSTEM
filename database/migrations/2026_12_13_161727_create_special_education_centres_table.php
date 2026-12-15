<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('special_education_centres', function (Blueprint $table) {
            $table->id('centreID');
            $table->string('centreName');
            $table->text('centreAddress');
            $table->string('contactNumber', 20);
            $table->string('emailAddress');
            $table->string('centreType');
            $table->text('services');
            $table->foreignId('ngoID')->constrained('users', 'id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('special_education_centres');
    }
};
