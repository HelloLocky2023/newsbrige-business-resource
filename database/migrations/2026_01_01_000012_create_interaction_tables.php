<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_message', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->string('email', 255);
            $table->string('subject', 200);
            $table->text('message');
            $table->string('status', 20)->default('UNREAD')->index();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('created_at');
        });

        Schema::create('newsletter_subscriber', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('email', 255)->unique();
            $table->string('status', 20)->default('ACTIVE');
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('site_config', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('config_key', 100)->unique();
            $table->text('config_value')->nullable();
            $table->string('config_group', 60)->default('general');
            $table->timestamps();
        });

        Schema::create('site_redirect', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('from_path', 500)->unique();
            $table->string('to_path', 500);
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_redirect');
        Schema::dropIfExists('site_config');
        Schema::dropIfExists('newsletter_subscriber');
        Schema::dropIfExists('contact_message');
    }
};
