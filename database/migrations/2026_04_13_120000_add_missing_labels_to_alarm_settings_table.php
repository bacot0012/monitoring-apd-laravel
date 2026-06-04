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
        Schema::table('alarm_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('alarm_settings', 'missing_labels')) {
                $table->json('missing_labels')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alarm_settings', function (Blueprint $table) {
            if (Schema::hasColumn('alarm_settings', 'missing_labels')) {
                $table->dropColumn('missing_labels');
            }
        });
    }
};
