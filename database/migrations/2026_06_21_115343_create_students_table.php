<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id('student_id');
            $table->string('student_name', 100);
            $table->string('ic_number', 20)->unique();
            $table->enum('gender', ['Male', 'Female']);
            $table->date('date_of_birth');
            $table->string('disability_type', 100);
            $table->foreignId('class_id')->nullable()
                ->constrained('classes', 'class_id')->nullOnDelete();
            $table->foreignId('parent_id')->nullable()
                ->constrained('parents', 'parent_id')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
