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
        Schema::create('student_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('student_full_name', 150);
            $table->string('student_nick_name', 80)->nullable();
            $table->string('birth_place', 120);
            $table->date('birth_date');
            $table->string('gender', 20);
            $table->text('address');
            $table->string('parent_name', 150);
            $table->string('parent_email', 190)->index();
            $table->string('phone', 30);
            $table->string('target_grade', 20);
            $table->text('message')->nullable();
            $table->string('status', 30)->default('new')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_registrations');
    }
};
