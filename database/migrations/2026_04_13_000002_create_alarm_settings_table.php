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
        if (Schema::hasTable('alarm_settings')) {
            return;
        }

        Schema::create('alarm_settings', function (Blueprint $table) {
            $table->id();
            $table->string('mode')->default('all_incomplete');
            $table->unsignedInteger('missing_threshold')->default(2);
            $table->unsignedInteger('required_count')->default(5);
            $table->string('esp32_ip')->nullable();
            $table->unsignedInteger('esp32_port')->default(80);
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alarm_settings');
    }
};
