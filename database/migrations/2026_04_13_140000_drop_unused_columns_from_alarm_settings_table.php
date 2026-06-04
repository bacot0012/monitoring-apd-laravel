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
            if (Schema::hasColumn('alarm_settings', 'mode')) {
                $table->dropColumn('mode');
            }

            if (Schema::hasColumn('alarm_settings', 'missing_threshold')) {
                $table->dropColumn('missing_threshold');
            }

            if (Schema::hasColumn('alarm_settings', 'required_count')) {
                $table->dropColumn('required_count');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alarm_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('alarm_settings', 'mode')) {
                $table->string('mode')->default('all_incomplete');
            }

            if (!Schema::hasColumn('alarm_settings', 'missing_threshold')) {
                $table->unsignedInteger('missing_threshold')->default(2);
            }

            if (!Schema::hasColumn('alarm_settings', 'required_count')) {
                $table->unsignedInteger('required_count')->default(5);
            }
        });
    }
};