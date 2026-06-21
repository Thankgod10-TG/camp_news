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
        Schema::create('posts', function (Blueprint $table) {
 $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');

            $table->string('slug')->unique();

            $table->text('body');

            $table->string('featured_image')->nullable();

            $table->enum('status', [
                'draft',
                'pending',
                'published',
                'rejected'
            ])->default('pending');

            $table->boolean('is_published')
                ->default(false);

            $table->timestamp('published_at')
                ->nullable();

            // Homepage featured content
            $table->boolean('is_featured')
                ->default(false);

            // Analytics
            $table->unsignedBigInteger('views')
                ->default(0);

            $table->unsignedBigInteger('likes')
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
        Schema::dropIfExists('posts');
    }
};
