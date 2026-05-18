<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campus_article_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('campus_articles', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('slug')->constrained('campus_article_categories')->nullOnDelete();
            $table->string('status')->default('draft')->after('cover_image_path');
            $table->string('meta_title')->nullable()->after('published_at');
            $table->text('meta_description')->nullable()->after('meta_title');
        });

        Schema::table('campus_announcements', function (Blueprint $table) {
            $table->string('status')->default('draft')->after('body');
            $table->string('meta_title')->nullable()->after('expires_at');
            $table->text('meta_description')->nullable()->after('meta_title');
        });

        Schema::table('campus_banners', function (Blueprint $table) {
            $table->string('status')->default('draft')->after('image_path');
            $table->timestamp('publish_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('campus_banners', function (Blueprint $table) {
            $table->dropColumn(['status', 'publish_at']);
        });

        Schema::table('campus_announcements', function (Blueprint $table) {
            $table->dropColumn(['status', 'meta_title', 'meta_description']);
        });

        Schema::table('campus_articles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn(['status', 'meta_title', 'meta_description']);
        });

        Schema::dropIfExists('campus_article_categories');
    }
};
