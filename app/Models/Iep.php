<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Iep extends Model
{
    protected $table = 'ieps';
    protected $primaryKey = 'iep_id';

    protected $fillable = [
        'student_id', 'teacher_id',
        'academic_goal', 'behavioural_goal', 'communication_goal',
        'diagnosis', 'prior_knowledge', 'ability', 'medical_needs',
        'support_needs', 'assistive_device', 'curriculum',
        'focus_functional', 'focus_academic', 'main_challenge',
        'long_term_goal', 'intervention_strategy', 'achievement',
        'start_date', 'review_date', 'status',
    ];

    protected $casts = [
        'focus_functional' => 'boolean',
        'focus_academic'   => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'teacher_id');
    }

    public function progressTrackings()
    {
        return $this->hasMany(ProgressTracking::class, 'iep_id', 'iep_id');
    }

    public static function createIep(array $data): self
    {
        return self::create($data);
    }

    public function editIep(array $data)
    {
        $this->update($data);
        return $this;
    }
}
