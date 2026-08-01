<?php

use App\Enums\GenderEnum;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();

            //basic info,
            $table->string("staff_id")->nullable()->default(null);
            $table->string('name')->nullable();
            $table->timestamp('dob')->nullable();
            $table->enum('gender', GenderEnum::values())->nullable()->default(null);
            $table->string('nationality')->nullable()->default(null);
            $table->string('identification_number')->nullable();
            $table->string('profile_img_src')->nullable()->default(null);
            $table->string('lang')->nullable()->default(null);

            $table->string('assigned_property_id')->nullable()->default(null);

            //contact info
            $table->string('phone_number')->nullable()->default(null);
            $table->timestamp('phone_number_verified_at')->nullable()->default(null);

            $table->string('email')->nullable()->default(null);
            $table->timestamp('email_verified_at')->nullable()->default(null);

            $table->string("emergency_contact_name")->nullable()->default(null);
            $table->string("emergency_contact_phone")->nullable()->default(null);
            $table->string("residential_address")->nullable()->default(null);


            $table->string("employment_type")->nullable()->default(null);
            $table->string("employment_status")->nullable()->default(null);
            $table->string("joined_date")->nullable()->default(null);
            $table->string("end_date")->nullable()->default(null);

            //account info
            $table->string("username");
            $table->string('password');
            $table->boolean('is_active')->default(true);

            $table->uuid('created_by')->nullable()->default(null);
            $table->uuid('updated_by')->nullable()->default(null);

            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
