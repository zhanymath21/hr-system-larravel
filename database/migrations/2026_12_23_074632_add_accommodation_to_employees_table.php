<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->enum('accommodation', ['inside', 'outside'])
                ->nullable()
                ->after('current_address')
                ->comment('inside = ស្នាក់ក្នុងក្រុមហ៊ុន, outside = ស្នាក់ក្រៅក្រុមហ៊ុន');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('accommodation');
        });
    }
};
