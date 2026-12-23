<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->nullable()->unique();
            $table->longText('description')->nullable();
            $table->string('type', 16)->default('free');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('price_status', 16)->default('approved');
            $table->string('thumbnail')->nullable();
            $table->string('status', 16)->default('draft');
            $table->unsignedInteger('order_no')->default(0);
            $table->timestamps();
            $table->index(['status', 'created_at']);
            $table->index(['instructor_id', 'status']);
            $table->index(['category_id', 'status']);
        });

        Schema::create('course_outline', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('order_no')->default(0);
            $table->timestamps();
            $table->index(['course_id', 'order_no', 'id']);
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('outline_id')->nullable()->constrained('course_outline')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->nullable()->unique();
            $table->string('seo_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->longText('content')->nullable();
            $table->string('content_format', 20)->default('html');
            $table->unsignedInteger('reading_time')->default(0);
            $table->string('video_url', 500)->nullable();
            $table->longText('description')->nullable();
            $table->string('duration', 50)->nullable();
            $table->string('lesson_type', 16)->default('mixed');
            $table->unsignedInteger('order_no')->default(0);
            $table->string('status', 16)->default('draft');
            $table->timestamps();
            $table->index(['course_id', 'status', 'order_no', 'id']);
            $table->index(['outline_id', 'order_no', 'id']);
        });

        Schema::create('lesson_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->string('file_name');
            $table->string('file_path', 500);
            $table->string('file_type', 50)->nullable();
            $table->timestamps();
            $table->index(['lesson_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_attachments');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('course_outline');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('categories');
    }
};