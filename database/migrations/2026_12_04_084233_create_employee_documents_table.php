<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->enum('category', [
                'employment_contract',
                'national_id',
                'passport',
                'cv',
                'education_certificate',
                'training_certificate',
                'warning_letter',
                'promotion_letter',
                'salary_adjustment_letter',
                'resignation_letter',
                'termination_letter',
                'other',
            ])->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path');                    // private disk path
            $table->string('original_filename');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->date('document_date')->nullable();
            $table->date('expiration_date')->nullable();
            $table->boolean('is_confidential')->default(true);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('replaced_document_id')->nullable()
                ->constrained('employee_documents')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index('expiration_date');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('employee_documents');
    }
};
