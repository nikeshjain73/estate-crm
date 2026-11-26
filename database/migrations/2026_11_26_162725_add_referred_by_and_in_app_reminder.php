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
        Schema::table('leads', function (Blueprint $table) {
            $table->string('referred_by', 255)->nullable()->after('lead_source');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->boolean('in_app_reminded')->default(false)->after('whatsapp_reminded');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('referred_by');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('in_app_reminded');
        });
    }
};
