<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id', 50)->unique(); // MANUAL input

            /* A. Basic Information */
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('full_name')->index();
            $table->string('khmer_name')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('place_of_birth', 100)->nullable();
            $table->string('nationality', 100)->nullable();
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed', 'other'])->nullable();
            $table->string('national_id', 100)->nullable();  // SENSITIVE
            $table->string('passport_number', 100)->nullable(); // SENSITIVE
            $table->string('tax_id', 100)->nullable();       // SENSITIVE
            $table->string('profile_photo')->nullable();

            /* B. Contact */
            $table->string('personal_email')->nullable();
            $table->string('company_email')->nullable();
            $table->string('primary_phone', 30)->nullable();
            $table->string('secondary_phone', 30)->nullable();
            $table->text('current_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('province', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('commune', 100)->nullable();
            $table->string('village', 100)->nullable();
            $table->string('country', 100)->default('Cambodia');

            /* C. Employment */
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('office_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete();
            $table->string('job_title')->nullable();
            $table->foreignId('employment_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('employment_status_id')->nullable()->constrained()->nullOnDelete();
            $table->date('hire_date')->nullable();
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->date('probation_start_date')->nullable();
            $table->date('probation_end_date')->nullable();
            $table->foreignId('supervisor_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->decimal('salary', 15, 2)->nullable();    // SENSITIVE
            $table->string('payment_method', 50)->nullable();
            $table->string('bank_name', 100)->nullable();    // SENSITIVE
            $table->string('bank_account_number', 100)->nullable(); // SENSITIVE
            $table->date('resignation_date')->nullable();
            $table->date('termination_date')->nullable();
            $table->text('employment_remarks')->nullable();

            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // login link
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['department_id', 'employment_status_id']);
            $table->index('hire_date');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
