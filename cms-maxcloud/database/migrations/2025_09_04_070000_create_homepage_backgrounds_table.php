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
        Schema::create('homepage_backgrounds', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['image', 'gradient', 'image_with_gradient']);
            $table->string('image_path')->nullable();
            $table->string('gradient_from')->nullable();
            $table->string('gradient_to')->nullable();
            $table->string('gradient_direction')->default('to right');
            $table->decimal('opacity', 3, 2)->default(0.8);
            $table->string('position')->default('center center');
            $table->string('size')->default('cover');
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_backgrounds');
    }
};
