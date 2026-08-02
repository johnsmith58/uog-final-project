<?php

use App\Enums\MaintenanceRequestStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            $table->enum('status', MaintenanceRequestStatusEnum::values())
                ->default(MaintenanceRequestStatusEnum::PENDING->value)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            $table->enum('status', [
                MaintenanceRequestStatusEnum::PENDING->value,
                MaintenanceRequestStatusEnum::IN_PROGRESS->value,
                MaintenanceRequestStatusEnum::COMPLETED->value,
                MaintenanceRequestStatusEnum::CANCELLED->value,
            ])->default(MaintenanceRequestStatusEnum::PENDING->value)->change();
        });
    }
};
