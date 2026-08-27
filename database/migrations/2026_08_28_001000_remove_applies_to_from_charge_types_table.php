<?php

use App\Enums\ChargeAppliesToEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('charge_types', function (Blueprint $table) {
            $table->dropColumn('applies_to');
        });
    }

    public function down(): void
    {
        Schema::table('charge_types', function (Blueprint $table) {
            $table->enum('applies_to', ChargeAppliesToEnum::values())
                ->default(ChargeAppliesToEnum::ALL_UNITS->value)
                ->after('basis');
        });
    }
};
