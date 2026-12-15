<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // BPPOKU Header / Maklumat Pendaftaran
            $table->string('bppoku_state', 60)->nullable();
            $table->string('bppoku_district', 80)->nullable();
            $table->string('bppoku_reg_no', 60)->nullable();
            $table->string('bppoku_reg_type', 80)->nullable(); // Pendaftaran Baharu, Pendaftaran Semula, Perubahan Kategori & Sub Kategori OKU, Penggantian Kad
            $table->string('bppoku_old_reg_no', 60)->nullable();
            $table->date('bppoku_reg_date')->nullable();

            // Bahagian A: Maklumat Peribadi
            $table->string('mykad_no', 20)->nullable();
            $table->string('army_ic_no', 30)->nullable();
            $table->string('marital_status', 40)->nullable();
            $table->unsignedTinyInteger('children_count')->nullable();
            $table->string('home_phone', 30)->nullable();
            $table->string('office_phone', 30)->nullable();
            $table->string('mailing_address', 255)->nullable();
            $table->string('mailing_city', 100)->nullable();
            $table->string('mailing_postcode', 10)->nullable();
            $table->string('mailing_state', 60)->nullable();

            // Bahagian A: Maklumat Pendidikan
            $table->string('education_level', 80)->nullable();
            $table->string('education_other', 100)->nullable();
            $table->string('field_of_study', 120)->nullable();
            $table->string('institution_name', 150)->nullable();

            // Bahagian A: Maklumat Pekerjaan
            $table->string('employment_sector', 80)->nullable();
            $table->string('employment_status', 80)->nullable();
            $table->string('occupation', 120)->nullable();
            $table->string('employer_name', 150)->nullable();
            $table->string('employer_phone', 30)->nullable();
            $table->string('employer_address', 255)->nullable();
            $table->string('employer_city', 100)->nullable();
            $table->string('employer_postcode', 10)->nullable();
            $table->string('employer_state', 60)->nullable();
            $table->string('monthly_income', 60)->nullable();
            $table->string('other_income_source', 150)->nullable();
            $table->string('seeking_job', 10)->nullable(); // Ya / Tidak

            // Bahagian A: Maklumat Waris Terdekat (Next of Kin)
            $table->string('nok_mykad_no', 20)->nullable();
            $table->string('nok_passport_no', 30)->nullable();
            $table->string('nok_full_name', 120)->nullable();
            $table->string('nok_nationality_type', 30)->nullable(); // Malaysia / Lain-lain
            $table->string('nok_nationality_other', 80)->nullable();
            $table->string('nok_relationship', 50)->nullable();
            $table->string('nok_relationship_other', 80)->nullable();
            $table->string('nok_occupation', 120)->nullable();
            $table->string('nok_monthly_income', 60)->nullable();
            $table->string('nok_permanent_address', 255)->nullable();
            $table->string('nok_permanent_postcode', 10)->nullable();
            $table->string('nok_permanent_city', 100)->nullable();
            $table->string('nok_permanent_state', 60)->nullable();
            $table->string('nok_home_phone', 30)->nullable();
            $table->string('nok_office_phone', 30)->nullable();
            $table->string('nok_mobile_phone', 30)->nullable();
            $table->string('nok_email', 255)->nullable();
            $table->string('nok_mailing_address', 255)->nullable();
            $table->string('nok_mailing_postcode', 10)->nullable();
            $table->string('nok_mailing_city', 100)->nullable();
            $table->string('nok_mailing_state', 60)->nullable();
        });

        Schema::table('child_profiles', function (Blueprint $table) {
            // Streamlined BPPOKU Child Fields
            $table->string('birth_cert_no', 40)->nullable()->after('my_kid_no');
            $table->string('oku_reg_no', 60)->nullable()->after('birth_cert_no');
            $table->string('oku_subcategory', 100)->nullable()->after('support_level'); // Bahagian E (IV Pembelajaran: Autisme Ringan/Sederhana/Teruk, GDD, ADHD, etc.)
            $table->string('func_mobility', 60)->nullable()->after('oku_subcategory'); // Bahagian G: Masalah Pergerakan
            $table->string('func_daily_living', 60)->nullable()->after('func_mobility'); // Bahagian G: Masalah Mengurus Aktiviti Harian
            $table->string('func_communication', 60)->nullable()->after('func_daily_living'); // Bahagian G: Kaedah Berkomunikasi
            $table->string('func_behavior', 60)->nullable()->after('func_communication'); // Bahagian G: Masalah Tingkah Laku
            $table->string('school_placement', 100)->nullable()->after('func_behavior'); // Bahagian K: Cadangan Penempatan Persekolahan
            $table->string('school_name', 150)->nullable()->after('school_placement');
        });
    }

    public function down(): void
    {
        Schema::table('child_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'birth_cert_no',
                'oku_reg_no',
                'oku_subcategory',
                'func_mobility',
                'func_daily_living',
                'func_communication',
                'func_behavior',
                'school_placement',
                'school_name',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'bppoku_state',
                'bppoku_district',
                'bppoku_reg_no',
                'bppoku_reg_type',
                'bppoku_old_reg_no',
                'bppoku_reg_date',
                'mykad_no',
                'army_ic_no',
                'marital_status',
                'children_count',
                'home_phone',
                'office_phone',
                'mailing_address',
                'mailing_city',
                'mailing_postcode',
                'mailing_state',
                'education_level',
                'education_other',
                'field_of_study',
                'institution_name',
                'employment_sector',
                'employment_status',
                'occupation',
                'employer_name',
                'employer_phone',
                'employer_address',
                'employer_city',
                'employer_postcode',
                'employer_state',
                'monthly_income',
                'other_income_source',
                'seeking_job',
                'nok_mykad_no',
                'nok_passport_no',
                'nok_full_name',
                'nok_nationality_type',
                'nok_nationality_other',
                'nok_relationship',
                'nok_relationship_other',
                'nok_occupation',
                'nok_monthly_income',
                'nok_permanent_address',
                'nok_permanent_postcode',
                'nok_permanent_city',
                'nok_permanent_state',
                'nok_home_phone',
                'nok_office_phone',
                'nok_mobile_phone',
                'nok_email',
                'nok_mailing_address',
                'nok_mailing_postcode',
                'nok_mailing_city',
                'nok_mailing_state',
            ]);
        });
    }
};
