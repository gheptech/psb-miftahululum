<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePortalTables extends Migration
{
    public function up()
    {
        Schema::create('portal_welcome', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->timestamps();
        });

        Schema::create('portal_backgrounds', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->timestamps();
        });

        Schema::create('portal_announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->timestamps();
        });

        Schema::create('portal_videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('embed_url');
            $table->timestamps();
        });

        Schema::create('portal_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->timestamps();
        });

        Schema::create('portal_brochures', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path');
            $table->timestamps();
        });

        Schema::create('portal_footer', function (Blueprint $table) {
            $table->id();
            $table->text('slogan')->nullable();
            $table->text('alamat')->nullable();
            $table->string('email')->nullable();
            $table->string('facebook')->nullable();
            $table->string('youtube')->nullable();
            $table->string('instagram')->nullable();
            $table->string('website')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('portal_welcome');
        Schema::dropIfExists('portal_backgrounds');
        Schema::dropIfExists('portal_announcements');
        Schema::dropIfExists('portal_videos');
        Schema::dropIfExists('portal_faqs');
        Schema::dropIfExists('portal_brochures');
        Schema::dropIfExists('portal_footer');
    }
}
