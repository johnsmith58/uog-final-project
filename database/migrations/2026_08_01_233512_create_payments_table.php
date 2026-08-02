<?php

use App\Enums\PaymentMethodTypeEnum;
use App\Enums\PaymentStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('payment_no')->unique();
            
            $table->uuid('charge_id')->nullable();
            $table->foreign('charge_id')->references('id')->on('charges')->onDelete('cascade');
            
            $table->uuid('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->decimal('amount', 12, 2);

            $table->enum('payment_method_type', PaymentMethodTypeEnum::values());

            $table->string('reference_no')->nullable();
            $table->dateTime('paid_at');

            $table->enum('status', PaymentStatusEnum::values());

            $table->uuid('verified_by')->nullable();
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('cascade');

            $table->timestamp('verified_at')->nullable();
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
        Schema::dropIfExists('payments');
    }
};
