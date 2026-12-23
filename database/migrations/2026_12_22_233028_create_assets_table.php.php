<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code', 50)->unique();
            $table->string('asset_class', 100)->index();
            $table->date('date_of_capitalization')->nullable();
            $table->string('ref_no', 100)->nullable();

            $table->text('description')->nullable();

            // Kratie Protocol
            $table->boolean('kratie_protocol')->default(false);

            // Depreciation
            $table->string('depreciation_method', 100)->nullable()
                ->comment('Straight Line, Declining Balance, Units of Production');
            $table->decimal('depreciation_rate', 8, 4)->nullable()
                ->comment('Percentage per year');

            // Values
            $table->decimal('cost_of_asset', 18, 2)->default(0);
            $table->decimal('accumulated_depreciation_py', 18, 2)->default(0)
                ->comment('Accumulated depreciation as at PY end');
            $table->decimal('additions_current_purchase', 18, 2)->default(0)
                ->comment('Additions / current purchases');
            $table->decimal('depreciation_base', 18, 2)->default(0)
                ->comment('Cost + Additions - Accumulated PY');

            // Optional useful fields
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('office_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();

            // Current custodian
            $table->string('current_user_name', 255)->nullable()
                ->comment('Who currently use this asset');
            $table->string('current_location', 255)->nullable();

            $table->text('remarks')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('date_of_capitalization');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
