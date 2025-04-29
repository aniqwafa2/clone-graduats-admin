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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('price');
            $table->integer('discount')->nullable();
            $table->string('thumbnail_image')->nullable();
            $table->string('thumbnail_video')->nullable();
            $table->string('place')->nullable();
            $table->boolean('is_quota_limited')->default(false);;
            $table->integer('quota_amount')->nullable();
            $table->integer('quota_filled')->default(0);
            $table->boolean('is_registration_limited')->default(false);
            $table->date('registration_start_date')->nullable();
            $table->date('registration_end_date')->nullable();
            $table->boolean('is_access_limited')->default(false);
            $table->date('access_start_date')->nullable();
            $table->date('access_end_date')->nullable();
            $table->unsignedBigInteger('type_id');
            $table->unsignedBigInteger('learning_mode_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
