<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resource_category', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->string('type', 40)->index(); // article | template | tool | case_study
            $table->string('module', 40)->nullable()->index(); // start | run | grow
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->timestamps();
            $table->index(['type', 'sort_order']);
        });

        Schema::create('article', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->string('summary', 600)->nullable();
            $table->longText('content');
            $table->unsignedBigInteger('category_id')->nullable()->index();
            $table->string('module', 40)->nullable()->index(); // start | run | grow | case_study
            $table->string('content_type', 40)->default('article')->index(); // article | case_study
            $table->string('status', 20)->default('DRAFT')->index(); // DRAFT | PUBLISHED | ARCHIVED
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'published_at']);
        });

        Schema::create('template', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->string('summary', 600)->nullable();
            $table->longText('content')->nullable();
            $table->unsignedBigInteger('category_id')->nullable()->index();
            $table->string('status', 20)->default('DRAFT')->index();
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('download_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('template_file', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('template_id')->index();
            $table->string('file_name', 255);
            $table->string('file_path', 500);
            $table->string('file_type', 20); // XLSX | DOCX | PDF | CSV
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedBigInteger('download_count')->default(0);
            $table->timestamps();
        });

        Schema::create('resource', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->string('summary', 600)->nullable();
            $table->longText('content')->nullable();
            $table->unsignedBigInteger('category_id')->nullable()->index();
            $table->string('positioning', 500)->nullable();
            $table->text('core_features')->nullable();
            $table->text('suitable_users')->nullable();
            $table->text('pros')->nullable();
            $table->text('limitations')->nullable();
            $table->text('pricing_info')->nullable();
            $table->string('official_url', 500)->nullable();
            $table->date('last_verified_at')->nullable();
            $table->string('status', 20)->default('DRAFT')->index();
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->unsignedBigInteger('click_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('resource_tag', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->string('slug', 150)->unique();
            $table->timestamps();
        });

        Schema::create('resource_tag_relation', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tag_id')->index();
            $table->unsignedBigInteger('resource_id')->index();
            $table->timestamps();
            $table->unique(['tag_id', 'resource_id']);
        });

        Schema::create('article_resource_relation', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('article_id')->index();
            $table->unsignedBigInteger('resource_id')->index();
            $table->timestamps();
            $table->unique(['article_id', 'resource_id']);
        });

        Schema::create('resource_click', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('resource_id')->index();
            $table->date('click_date')->index();
            $table->unsignedBigInteger('clicks')->default(0);
            $table->timestamps();
            $table->unique(['resource_id', 'click_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resource_click');
        Schema::dropIfExists('article_resource_relation');
        Schema::dropIfExists('resource_tag_relation');
        Schema::dropIfExists('resource_tag');
        Schema::dropIfExists('resource');
        Schema::dropIfExists('template_file');
        Schema::dropIfExists('template');
        Schema::dropIfExists('article');
        Schema::dropIfExists('resource_category');
    }
};
