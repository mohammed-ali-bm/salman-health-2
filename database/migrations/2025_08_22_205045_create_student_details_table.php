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
        Schema::create('student_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('full_name_arabic')->nullable(); // الاسم الرباعي
            $table->string('full_name_english')->nullable(); // الاسم الرباعي بالانجليزية
            $table->date('birth_date')->nullable(); // تاريخ الميلاد
            $table->string('nationality')->nullable(); // الجنسية
            $table->string('mobile_number')->nullable(); // رقم الجوال
            $table->string('email')->nullable(); // البريد الإلكتروني
            $table->string('qualification')->nullable(); // المؤهل
            $table->string('classification_number')->nullable(); // رقم التصنيف ان وجد
            $table->boolean('is_completed')->default(false); // Track if profile is complete
            $table->timestamps();

            // Ensure one record per student
            $table->unique('student_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_details');
    }
};
