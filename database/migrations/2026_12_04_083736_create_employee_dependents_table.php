<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employee_dependents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('dependent_name');
            $table->enum('relationship', ['spouse', 'son', 'daughter', 'father', 'mother', 'other']);
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('national_id', 100)->nullable();
            $table->string('occupation')->nullable();
            $table->string('phone_number', 30)->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_financially_dependent')->default(true);
            $table->string('supporting_document_path')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('employee_dependents');
    }
};
