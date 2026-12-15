<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employee_work_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->string('industry', 100)->nullable();
            $table->string('position')->nullable();
            $table->string('department')->nullable();
            $table->string('employment_type', 100)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('last_salary', 15, 2)->nullable();
            $table->text('reason_for_leaving')->nullable();
            $table->string('supervisor_name')->nullable();
            $table->string('supervisor_contact', 50)->nullable();
            $table->text('job_description')->nullable();
            $table->string('document_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('employee_work_experiences');
    }
};
