<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('candidate_interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->timestamp('scheduled_at');
            $table->string('interview_type', 50)->default('in_person'); // phone, video, in_person
            $table->string('location')->nullable();
            $table->foreignId('interviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('result', ['pending', 'passed', 'failed', 'no_show', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->integer('score')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('candidate_interviews');
    }
};
