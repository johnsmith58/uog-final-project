<?php

use App\Enums\ChargeAppliesToEnum;
use App\Enums\ChargeBasisEnum;
use App\Enums\ChargeFrequencyEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('charges', function (Blueprint $table) {
            $table->uuid('charge_type_id')->nullable()->after('charge_no');
        });

        $types = [
            'maintenance_fee' => ['Maintenance Fee', 'Maintenance', ChargeFrequencyEnum::MONTHLY, 0, ChargeBasisEnum::FIXED_PER_UNIT],
            'rent' => ['Monthly Rent', 'Rent', ChargeFrequencyEnum::MONTHLY, 0, ChargeBasisEnum::FIXED_PER_UNIT],
            'utility' => ['Utility Service', 'Utility', ChargeFrequencyEnum::MONTHLY, 0, ChargeBasisEnum::FIXED_PER_UNIT],
            'parking_fee' => ['Parking Fee', 'Parking', ChargeFrequencyEnum::MONTHLY, 0, ChargeBasisEnum::FIXED_PER_UNIT],
            'penalty' => ['Penalty', 'Penalty', ChargeFrequencyEnum::ONE_TIME, 0, ChargeBasisEnum::FIXED_PER_UNIT],
            'other' => ['Other Charge', 'Other', ChargeFrequencyEnum::ONE_TIME, 0, ChargeBasisEnum::FIXED_PER_UNIT],
        ];

        foreach ($types as $legacyValue => [$name, $category, $frequency, $amount, $basis]) {
            $id = (string) Str::uuid();
            DB::table('charge_types')->insert([
                'id' => $id,
                'name' => $name,
                'category' => $category,
                'frequency' => $frequency->value,
                'amount' => $amount,
                'basis' => $basis->value,
                'applies_to' => ChargeAppliesToEnum::ALL_UNITS->value,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('charges')->where('charge_type', $legacyValue)->update(['charge_type_id' => $id]);
        }

        Schema::table('charges', function (Blueprint $table) {
            $table->foreign('charge_type_id')->references('id')->on('charge_types')->nullOnDelete();
            $table->dropColumn('charge_type');
        });
    }

    public function down(): void
    {
        Schema::table('charges', function (Blueprint $table) {
            $table->dropForeign(['charge_type_id']);
            $table->string('charge_type')->nullable();
        });

        Schema::table('charges', function (Blueprint $table) {
            $table->dropColumn('charge_type_id');
        });
    }
};
