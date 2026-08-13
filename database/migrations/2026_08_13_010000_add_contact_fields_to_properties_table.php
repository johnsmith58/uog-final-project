<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('hotline')->nullable()->after('address');
            $table->string('email')->nullable()->after('hotline');
            $table->string('office')->nullable()->after('email');
            $table->string('hours')->nullable()->after('office');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['hotline', 'email', 'office', 'hours']);
        });
    }
};
