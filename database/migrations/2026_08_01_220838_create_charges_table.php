<?php

use Illuminate\Database\Migrations\Migration;
use App\Enums\ChargeStatusEnum;
use App\Enums\ChargeTypeEnum;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('charges', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('user_id')->nullable();//owner, tenant
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->uuid('unit_id')->nullable();
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('cascade');

            $table->string('charge_no')->unique();

            $table->enum('charge_type', ChargeTypeEnum::values())->default('other');

            $table->string('title');
            $table->text('description')->nullable();

            $table->date('billing_month')->nullable();
            $table->date('due_date');

            $table->decimal('amount', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('balance_amount', 12, 2);

            $table->enum('status', ChargeStatusEnum::values())->default('pending');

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
        Schema::dropIfExists('invoices');
    }
};
