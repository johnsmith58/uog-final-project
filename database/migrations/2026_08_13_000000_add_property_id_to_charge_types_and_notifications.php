<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('charge_types', function (Blueprint $table) {
            $table->foreignUuid('property_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->foreignUuid('property_id')->nullable()->after('batch_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('property_id');
        });

        Schema::table('charge_types', function (Blueprint $table) {
            $table->dropConstrainedForeignId('property_id');
        });
    }
};
