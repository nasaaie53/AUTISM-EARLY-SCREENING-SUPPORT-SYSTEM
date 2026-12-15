<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'user_role')) {
                $table->string('user_role', 20)->default('parent')->after('email'); // parent | ngo
            }
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable()->after('user_role');
            }
            if (! Schema::hasColumn('users', 'city')) {
                $table->string('city', 100)->nullable()->after('phone');
            }
            // Parent-specific attribute
            if (! Schema::hasColumn('users', 'relationship')) {
                $table->string('relationship', 50)->nullable()->after('city');
            }
            // NGO-specific attributes
            if (! Schema::hasColumn('users', 'ngo_name')) {
                $table->string('ngo_name', 150)->nullable()->after('relationship');
            }
            if (! Schema::hasColumn('users', 'registration_no')) {
                $table->string('registration_no', 60)->nullable()->after('ngo_name');
            }
            if (! Schema::hasColumn('users', 'address')) {
                $table->string('address', 255)->nullable()->after('registration_no');
            }
            if (! Schema::hasColumn('users', 'services_description')) {
                $table->text('services_description')->nullable()->after('address');
            }
        });

        Schema::create('child_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('child_code', 30)->unique();
            $table->string('child_name', 120);
            $table->string('my_kid_no', 30)->nullable();
            $table->date('date_of_birth');
            $table->string('gender', 20);
            $table->string('support_level', 80)->default('Not Yet Diagnosed');
            $table->text('developmental_notes')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_profiles');

        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter([
                'user_role',
                'phone',
                'city',
                'relationship',
                'ngo_name',
                'registration_no',
                'address',
                'services_description',
            ], fn ($c) => Schema::hasColumn('users', $c));

            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
