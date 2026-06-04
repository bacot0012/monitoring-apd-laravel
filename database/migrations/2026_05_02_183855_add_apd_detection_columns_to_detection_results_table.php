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
        Schema::table('detection_results', function (Blueprint $table) {
            // Add APD detection columns if they don't exist
            if (!Schema::hasColumn('detection_results', 'status')) {
                $table->enum('status', ['tanpa_apd', 'lengkap'])->nullable()->after('id');
            }
            if (!Schema::hasColumn('detection_results', 'detected_total')) {
                $table->unsignedInteger('detected_total')->default(0)->after('status');
            }
            if (!Schema::hasColumn('detection_results', 'missing_count')) {
                $table->unsignedInteger('missing_count')->default(0)->after('detected_total');
            }
            if (!Schema::hasColumn('detection_results', 'alarm')) {
                $table->boolean('alarm')->default(false)->after('missing_count');
            }
            if (!Schema::hasColumn('detection_results', 'source')) {
                $table->string('source', 30)->nullable()->after('alarm');
            }
            if (!Schema::hasColumn('detection_results', 'frame_name')) {
                $table->string('frame_name', 20)->nullable()->after('source');
            }
            if (!Schema::hasColumn('detection_results', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('frame_name');
            }
            if (!Schema::hasColumn('detection_results', 'detected_labels')) {
                $table->json('detected_labels')->nullable()->after('photo_path');
            }
            if (!Schema::hasColumn('detection_results', 'missing_labels')) {
                $table->json('missing_labels')->nullable()->after('detected_labels');
            }
            if (!Schema::hasColumn('detection_results', 'detected_map')) {
                $table->json('detected_map')->nullable()->after('missing_labels');
            }
            if (!Schema::hasColumn('detection_results', 'model')) {
                $table->string('model')->nullable()->after('detected_map');
            }
            if (!Schema::hasColumn('detection_results', 'captured_at')) {
                $table->timestamp('captured_at')->nullable()->after('model');
            }
            
            // Add indices for efficient queries
            if (!Schema::hasColumn('detection_results', 'status')) {
                $table->index(['status', 'captured_at']);
                $table->index(['frame_name', 'captured_at']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detection_results', function (Blueprint $table) {
            $columns = [
                'status', 'detected_total', 'missing_count', 'alarm', 
                'source', 'frame_name', 'photo_path', 'detected_labels', 'missing_labels', 
                'detected_map', 'model', 'captured_at'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('detection_results', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
