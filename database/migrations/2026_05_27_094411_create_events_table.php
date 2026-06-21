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
        Schema::create('events', function (Blueprint $table) {
$table->id();

            // User who created event
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('category_id')
                ->constrained()
                ->onDelete('cascade');

            // Basic info
            $table->string('title');

            $table->string('slug')->unique();

            $table->longText('description');

            // Event image
            $table->string('image')->nullable();

            // Venue / Location
            $table->string('location')->nullable();

            // Online meeting link
            $table->string('event_link')->nullable();

            // Event timing
            $table->date('event_date');

            $table->time('start_time')->nullable();

            $table->time('end_time')->nullable();

            // Registration deadline
            $table->timestamp('registration_deadline')
                ->nullable();

            // Event organizer
            $table->string('organizer')->nullable();

            // Maximum attendees
            $table->integer('max_attendees')
                ->nullable();

            // Visibility
            $table->enum('visibility', [
                'public',
                'students',
                'staff'
            ])->default('students');

            // Status workflow
            $table->enum('status', [
                'draft',
                'pending',
                'approved',
                'rejected',
                'cancelled'
            ])->default('pending');

            // Featured event
            $table->boolean('is_featured')
                ->default(false);

            // Published state
            $table->boolean('is_published')
                ->default(false);

            // AI moderation status
            $table->enum('ai_status', [
                'unchecked',
                'safe',
                'flagged'
            ])->default('unchecked');

            // Event views
            $table->unsignedBigInteger('views')
                ->default(0);

            $table->timestamps();

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
