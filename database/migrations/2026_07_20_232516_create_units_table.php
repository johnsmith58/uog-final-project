<?php

use Illuminate\Database\Migrations\Migration;
use App\Enums\UnitStatusEnum;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('property_id')->nullable();
            $table->foreign('property_id')->references('id')->on('properties')->onDelete('cascade');

            $table->uuid('building_id')->nullable();
            $table->foreign('building_id')->references('id')->on('buildings')->onDelete('cascade');

            $table->string('code')->nullable()->default(null);
            $table->string('floor')->nullable()->default(null);
            $table->string('unit_type')->nullable()->default(null); //studio, 1-2-3 bedroom, penthouse
            $table->string('area')->nullable()->default(null);

            $table->enum('unit_status', UnitStatusEnum::values())->nullable()->default(null);
            $table->bigInteger('monthly_price')->nullable()->default(null);

            $table->uuid('created_by')->nullable()->default(null);
            $table->uuid('updated_by')->nullable()->default(null);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
