<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MakeDetectionResultsNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Use raw statements to avoid requiring doctrine/dbal in all environments
        DB::statement("ALTER TABLE `detection_results` MODIFY `apd_monitoring_id` bigint UNSIGNED NULL;");
        DB::statement("ALTER TABLE `detection_results` MODIFY `image_snapshot_path` varchar(255) COLLATE utf8mb4_unicode_ci NULL;");
        DB::statement("ALTER TABLE `detection_results` MODIFY `detections` json NULL;");
        DB::statement("ALTER TABLE `detection_results` MODIFY `detection_time` timestamp NULL;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Attempt to revert to NOT NULL where reasonable; keep safe defaults
        DB::statement("ALTER TABLE `detection_results` MODIFY `apd_monitoring_id` bigint UNSIGNED NOT NULL;");
        DB::statement("ALTER TABLE `detection_results` MODIFY `image_snapshot_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL;");
        DB::statement("ALTER TABLE `detection_results` MODIFY `detections` json NOT NULL;");
        DB::statement("ALTER TABLE `detection_results` MODIFY `detection_time` timestamp NOT NULL;");
    }
}
