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
        if (Schema::hasTable('detection_results')) {
            return;
        }

        Schema::create('detection_results', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['tanpa_apd', 'lengkap']);
            $table->unsignedInteger('detected_total')->default(0);
            $table->unsignedInteger('missing_count')->default(0);
            $table->boolean('alarm')->default(false);
            $table->string('source', 30)->nullable();
            $table->string('frame_name', 20)->nullable();
            $table->string('photo_path')->nullable();
            $table->json('detected_labels')->nullable();
            $table->json('missing_labels')->nullable();
            $table->json('detected_map')->nullable();
            $table->string('model')->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'captured_at']);
            $table->index(['frame_name', 'captured_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detection_results');
    }
};
