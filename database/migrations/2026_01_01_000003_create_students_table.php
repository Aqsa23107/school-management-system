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
            $table->string('admission_number')->unique();
            $table->string('student_name');
            $table->string('father_name');
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->date('date_of_birth');
            $table->string('student_email')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('guardian_contact');
            $table->text('address');
            $table->string('profile_picture')->nullable();
            $table->date('admission_date');
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('previous_class')->nullable();
            $table->string('section')->nullable();
            $table->string('previous_school')->nullable();
            $table->enum('status', ['Active', 'Inactive', 'Passed Out'])->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
