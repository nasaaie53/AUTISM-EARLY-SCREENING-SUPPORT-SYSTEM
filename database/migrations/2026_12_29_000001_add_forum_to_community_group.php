<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Existing chat records remain available as forum posts.
        Schema::table('group_messages', function (Blueprint $table) {
            $table->string('postTitle', 150)->nullable();
        });

        Schema::create('group_comments', function (Blueprint $table) {
            $table->id('commentID');
            $table->foreignId('messageID')->constrained('group_messages', 'messageID')->cascadeOnDelete();
            $table->foreignId('parentID')->constrained('users', 'id');
            $table->text('commentContent');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_comments');

        Schema::table('group_messages', function (Blueprint $table) {
            $table->dropColumn('postTitle');
        });
    }
};
