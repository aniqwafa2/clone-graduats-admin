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
        Schema::create('zoom_meetings', function (Blueprint $table) {
            $table->id();

            $table->string('zoom_id')->unique();

            $table->string('topic');
            $table->text('agenda')->nullable();
            $table->dateTime('start_time');
            $table->unsignedInteger('duration');
            $table->string('passcode')->nullable();
            $table->string('host_url', 2048);
            $table->string('join_url', 2048); // URL for participants to join the meeting.
            $table->string('status')->default('pending'); // Current status of the meeting (e.g., 'pending', 'started', 'ended', 'canceled').
            $table->unsignedTinyInteger('type')->default(2); // Zoom meeting type (e.g., 1=Instant, 2=Scheduled, 3=Recurring, 8=Webinar).
            $table->json('settings')->nullable();

            $table->unsignedBigInteger('module_resource_id');
            $table->unsignedBigInteger('host_user_id');
            $table->unsignedBigInteger('created_by');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zoom_meetings');
    }
};
