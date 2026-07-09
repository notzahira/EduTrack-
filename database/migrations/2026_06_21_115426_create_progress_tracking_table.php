<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_trackings', function (Blueprint $table) {
            $table->id('progress_id');
            $table->foreignId('iep_id')
                ->constrained('ieps', 'iep_id')->cascadeOnDelete();
            $table->foreignId('teacher_id')
                ->constrained('teachers', 'teacher_id')->cascadeOnDelete();
            $table->date('progress_date');
            $table->enum('achievement_level', [
                'Not Started', 'In Progress', 'Achieved', 'Not Achieved'
            ])->default('Not Started');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_trackings');
    }
};
