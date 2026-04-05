<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('school_photo')->nullable()->after('school_name');
            $table->string('school_photo_alt', 120)->nullable()->after('school_photo');
            $table->foreignId('headmaster_teacher_id')->nullable()->constrained('teachers')->nullOnDelete()->after('school_photo_alt');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('headmaster_teacher_id');
            $table->dropColumn(['school_photo', 'school_photo_alt']);
        });
    }
};
