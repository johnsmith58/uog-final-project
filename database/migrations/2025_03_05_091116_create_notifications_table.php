<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('title');
            $table->text('content')->nullable()->default(null);
            $table->text('body')->nullable()->default(null);

            $table->nullableUuidMorphs('modelable');

            $table->nullableUuidMorphs('receiverable');
            $table->nullableUuidMorphs('senderable');

            $table->timestamp('send_at');
            $table->timestamp('read_at')->nullable()->default(null);
            $table->boolean('is_system')->default(false);

            $table->json('meta_data')->nullable()->default(null);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
