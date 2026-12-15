<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('candidate_code', 30)->unique(); // internal system code (auto)
            $table->string('full_name')->index();
            $table->string('khmer_name')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('nationality', 100)->nullable();
            $table->string('phone_number', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('current_address')->nullable();
            $table->string('province', 100)->nullable();
            $table->string('position_applied')->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('expected_salary', 15, 2)->nullable();
            $table->date('expected_start_date')->nullable();
            $table->string('source_of_application', 100)->nullable();
            $table->date('application_date');
            $table->string('status', 30)->default('new')->index();
            $table->foreignId('converted_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->timestamp('converted_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
