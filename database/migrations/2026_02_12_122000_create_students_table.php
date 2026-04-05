<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150);
            $table->string('nis', 40)->nullable()->unique();
            $table->string('gender', 20)->nullable()->index();
            $table->date('birth_date')->nullable();
            $table->string('grade', 20)->nullable()->index();
            $table->boolean('is_active')->default(true)->index();
            $table->string('photo')->nullable();
            $table->string('parent_name', 150)->nullable();
            $table->string('parent_phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
