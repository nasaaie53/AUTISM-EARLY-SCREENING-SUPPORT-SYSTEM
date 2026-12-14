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
        Schema::create('community_group_parent', function (Blueprint $table) {
            $table->foreignId('parentID')->constrained('users', 'id');
            $table->foreignId('groupID')->constrained('community_groups', 'groupID');
            $table->primary(['parentID', 'groupID']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('community_group_parent');
    }
};
