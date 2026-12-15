<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->boolean('fingerprint_collected')->default(false)->after('profile_photo');
            $table->date('fingerprint_date')->nullable()->after('fingerprint_collected');
            $table->string('fingerprint_image')->nullable()->after('fingerprint_date');
            $table->string('guarantor_name', 255)->nullable()->after('fingerprint_image');
            $table->string('guarantor_phone', 30)->nullable()->after('guarantor_name');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'fingerprint_collected',
                'fingerprint_date',
                'fingerprint_image',
                'guarantor_name',
                'guarantor_phone',
            ]);
        });
    }
};
