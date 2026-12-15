<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Address detail (matches form: House No, Group/Village)
            $table->string('house_number', 50)->nullable()->after('village');
            $table->string('group_name', 100)->nullable()->after('house_number');

            // Marital status (form checkbox variant) — separate from the
            // existing marital_status enum so we don't break existing data.
            $table->enum('marital_status_detail', ['single', 'married', 'widow', 'other'])
                ->nullable()
                ->after('marital_status');

            // Formal education summary (free-text years/labels that print
            // on the physical form; full detail still lives in employee_educations)
            $table->string('primary_school_years', 50)->nullable()->after('nationality');
            $table->string('secondary_school_years', 50)->nullable()->after('primary_school_years');
            $table->string('high_school_years', 50)->nullable()->after('secondary_school_years');

            // Languages
            $table->string('native_language', 50)->default('Khmer')->after('high_school_years');
            $table->string('foreign_language', 100)->nullable()->after('native_language');
        });

        Schema::table('employee_dependents', function (Blueprint $table) {
            $table->boolean('has_own_income')->default(false)->after('is_financially_dependent');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'house_number',
                'group_name',
                'marital_status_detail',
                'primary_school_years',
                'secondary_school_years',
                'high_school_years',
                'native_language',
                'foreign_language',
            ]);
        });

        Schema::table('employee_dependents', function (Blueprint $table) {
            $table->dropColumn('has_own_income');
        });
    }
};
