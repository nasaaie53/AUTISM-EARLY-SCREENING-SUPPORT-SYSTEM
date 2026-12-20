
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('observation_logs', function (Blueprint $table) {
            $table->json('observedBehaviour')->change();
            $table->json('environmentalAntecedent')->nullable()->change();
            $table->json('reaction')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('observation_logs', function (Blueprint $table) {
            $table->string('observedBehaviour', 500)->change();
            $table->string('environmentalAntecedent', 500)->nullable()->change();
            $table->string('reaction', 500)->nullable()->change();
        });
    }
};
