<?php

use App\Enums\MaintenanceRequestPriorityEnum;
use App\Enums\MaintenanceRequestStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('request_user_id')->nullable(); //property owner, tenant
            $table->foreign('request_user_id')->references('id')->on('users')->onDelete('cascade');

            $table->uuid('assigned_user_id')->nullable(); //property owner, tenant
            $table->foreign('assigned_user_id')->references('id')->on('users')->onDelete('cascade');

            $table->uuid('unit_id')->nullable();
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('cascade');

            $table->uuid('maintenance_request_category_id')->nullable();
            $table->foreign('maintenance_request_category_id')->references('id')->on('maintenance_request_categories')->onDelete('cascade');

            $table->string('title')->nullable()->default(null);
            $table->string('category')->nullable()->default(null);
            $table->text('description')->nullable()->default(null);

            $table->enum('priority', MaintenanceRequestPriorityEnum::values())->nullable()->default(null);
            $table->enum('status', MaintenanceRequestStatusEnum::values())->default('pending');

            $table->date('request_date')->nullable();
            $table->date('completed_date')->nullable();

            $table->text('remark')->nullable();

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
        Schema::dropIfExists('maintenance_requests');
    }
};
