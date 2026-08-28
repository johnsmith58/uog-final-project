<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('type')->default('charge')->after('unit_id');
        });

        DB::table('invoices')
            ->whereIn('payment_id', function ($query) {
                $query->select('payments.id')
                    ->from('payments')
                    ->join('charges', 'charges.id', '=', 'payments.charge_id')
                    ->join('charge_types', 'charge_types.id', '=', 'charges.charge_type_id')
                    ->where('charge_types.category', 'Rent');
            })
            ->update(['type' => 'rent']);
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
