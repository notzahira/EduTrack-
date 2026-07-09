<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes';
    protected $primaryKey = 'class_id';

    protected $fillable = [
        'class_name', 'academic_year', 'teacher_id',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'teacher_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id', 'class_id');
    }

    public function getClassInfo()
    {
        return [
            'class_name' => $this->class_name,
            'academic_year' => $this->academic_year,
            'teacher' => $this->teacher?->teacher_name,
            'total_students' => $this->students()->count(),
        ];
    }

    public function getStudents()
    {
        return $this->students;
    }
}
