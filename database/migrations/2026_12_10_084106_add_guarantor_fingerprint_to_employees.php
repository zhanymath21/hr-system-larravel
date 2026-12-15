<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->boolean('guarantor_fingerprint_collected')->default(false)->after('guarantor_phone');
            $table->date('guarantor_fingerprint_date')->nullable()->after('guarantor_fingerprint_collected');
            $table->string('guarantor_fingerprint_image')->nullable()->after('guarantor_fingerprint_date');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'guarantor_fingerprint_collected',
                'guarantor_fingerprint_date',
                'guarantor_fingerprint_image',
            ]);
        });
    }
};
