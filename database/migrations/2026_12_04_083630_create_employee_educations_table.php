<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employee_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('education_level', 100);
            $table->string('school_name');
            $table->string('faculty')->nullable();
            $table->string('major')->nullable();
            $table->string('degree')->nullable();
            $table->string('country', 100)->nullable();
            $table->year('start_year')->nullable();
            $table->year('graduation_year')->nullable();
            $table->enum('status', ['graduated', 'studying', 'incomplete'])->default('graduated');
            $table->string('document_path')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('employee_educations');
    }
};
