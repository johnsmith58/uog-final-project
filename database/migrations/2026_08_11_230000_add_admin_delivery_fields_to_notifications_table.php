<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->uuid('batch_id')->nullable()->after('id')->index();
            $table->string('priority', 20)->default('info')->after('body');
            $table->string('channel', 20)->default('in_app')->after('priority');
            $table->string('status', 20)->default('sent')->after('channel')->index();
            $table->string('recipient_label')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex(['batch_id']);
            $table->dropIndex(['status']);
            $table->dropColumn(['batch_id', 'priority', 'channel', 'status', 'recipient_label']);
        });
    }
};
