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
        Schema::create('teachers', function (Blueprint $table) {
    $table->id();
    $table->string('lname');
    $table->string('fname');
    $table->string('subject');
    $table->timestamps();
});

Schema::create('activities', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('description');
    $table->timestamps();
});

Schema::create('students', function (Blueprint $table) {
    $table->id();
    $table->string('lname');
    $table->string('fname');
    $table->timestamps();
});

Schema::create('student_activities', function (Blueprint $table) {
    $table->id();
    $table->foreignId('teacher_id')->nullable()->constrained('teachers')->onDelete('cascade');
    $table->foreignId('student_id')->nullable()->constrained('students')->onDelete('cascade');
    $table->foreignId('activity_id')->nullable()->constrained('activities')->onDelete('cascade');
    $table->string('description');
    $table->timestamps();
});



    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_activities');
        Schema::dropIfExists('students');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('teachers');
    }
};
