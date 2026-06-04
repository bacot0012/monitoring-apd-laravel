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
        if (!Schema::hasTable('detection_results')) {
            return;
        }

        Schema::table('detection_results', function (Blueprint $table) {
            if (!Schema::hasColumn('detection_results', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('frame_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('detection_results')) {
            return;
        }

        Schema::table('detection_results', function (Blueprint $table) {
            if (Schema::hasColumn('detection_results', 'photo_path')) {
                $table->dropColumn('photo_path');
            }
        });
    }
};