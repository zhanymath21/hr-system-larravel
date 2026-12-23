<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();

            $table->date('movement_date')->nullable();
            $table->string('movement_category', 100)->nullable()
                ->comment('Purchase, Transfer, Return, Disposal, Repair, Other');

            $table->string('move_to_who', 255)->nullable();
            $table->date('return_to_date')->nullable();
            $table->text('reason')->nullable();
            $table->string('location', 255)->nullable();
            $table->string('current_user', 255)->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('movement_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_histories');
    }
};
