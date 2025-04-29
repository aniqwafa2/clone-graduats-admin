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
        Schema::create('module_resources', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_module_id');
            $table->enum('source_type',['text', 'video', 'assignment','quiz','live']);
            $table->integer('sort_order')->default(0);
            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('video_link')->nullable();
            $table->timestamp('due_date')->nullable();
            $table->timestamp('event_date')->nullable();
            $table->integer('duration_in_minute');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_resources');
    }
};
