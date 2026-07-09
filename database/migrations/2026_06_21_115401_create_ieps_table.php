<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ieps', function (Blueprint $table) {
            $table->id('iep_id');
            $table->foreignId('student_id')
                ->constrained('students', 'student_id')->cascadeOnDelete();
            $table->foreignId('teacher_id')
                ->constrained('teachers', 'teacher_id')->cascadeOnDelete();
            $table->text('academic_goal')->nullable();
            $table->text('behavioural_goal')->nullable();
            $table->text('communication_goal')->nullable();
            $table->date('start_date');
            $table->date('review_date');
            $table->enum('status', ['Active', 'Completed'])->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ieps');
    }
};
