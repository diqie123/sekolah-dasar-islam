<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('type', 30)->default('berita')->index()->after('slug');
            $table->text('excerpt')->nullable()->after('type');
            $table->string('attachment_path')->nullable()->after('featured_image');
            $table->string('external_url', 2000)->nullable()->after('attachment_path');
            $table->date('event_date')->nullable()->after('external_url');
            $table->string('location', 190)->nullable()->after('event_date');
            $table->unsignedInteger('sort_order')->default(0)->index()->after('location');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropIndex(['sort_order']);
            $table->dropColumn([
                'type',
                'excerpt',
                'attachment_path',
                'external_url',
                'event_date',
                'location',
                'sort_order',
            ]);
        });
    }
};
