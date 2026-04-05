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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('school_name', 190)->nullable();
            $table->text('footer_description')->nullable();
            $table->string('footer_badge_text', 120)->nullable();
            $table->string('footer_motto', 160)->nullable();
            $table->text('address')->nullable();
            $table->string('operational_hours', 120)->nullable();
            $table->string('phone_display', 50)->nullable();
            $table->string('whatsapp_number', 30)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('map_embed_url', 2000)->nullable();
            $table->string('instagram_url', 2000)->nullable();
            $table->string('youtube_url', 2000)->nullable();
            $table->string('facebook_url', 2000)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
