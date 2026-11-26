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
        Schema::table('users', function (Blueprint $table) {
            $table->string('whatsapp_phone', 25)->nullable()->after('notification_delivery');
            $table->string('whatsapp_apikey', 100)->nullable()->after('whatsapp_phone');
            $table->boolean('whatsapp_reminders_enabled')->default(true)->after('whatsapp_apikey');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->boolean('whatsapp_reminded')->default(false)->after('is_completed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_phone', 'whatsapp_apikey', 'whatsapp_reminders_enabled']);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('whatsapp_reminded');
        });
    }
};
