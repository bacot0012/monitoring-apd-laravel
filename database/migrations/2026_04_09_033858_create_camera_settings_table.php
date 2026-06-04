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
        Schema::create('camera_settings', function (Blueprint $table) {
            $table->id();
            $table->string('frame_name')->unique(); // frame1, frame2, etc
            $table->string('ip')->nullable();
            $table->integer('port')->default(81);
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camera_settings');
    }
};
