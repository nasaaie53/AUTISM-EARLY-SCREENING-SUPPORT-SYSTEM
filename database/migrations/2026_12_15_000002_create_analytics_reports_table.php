<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_reports', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g. RPT-2026-001
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->string('module'); // Screening, Behavior Monitoring, Speech Therapy, etc.
            $table->date('report_date');
            $table->unsignedTinyInteger('score'); // 0 - 100
            $table->string('status'); // Improving, Stable, Needs Attention
            $table->text('summary');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_reports');
    }
};
