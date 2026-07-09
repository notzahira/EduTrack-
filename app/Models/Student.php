<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'student_id';

    protected $fillable = [
        'student_name', 'ic_number', 'gender', 'date_of_birth',
        'disability_type', 'class_id', 'parent_id',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id', 'class_id');
    }

    public function parentUser()
    {
        return $this->belongsTo(ParentUser::class, 'parent_id', 'parent_id');
    }

    public function ieps()
    {
        return $this->hasMany(Iep::class, 'student_id', 'student_id');
    }

    public function remarks()
    {
        return $this->hasMany(StudentRemark::class, 'student_id', 'student_id');
    }

    public function getProfile()
    {
        return $this->load(['schoolClass', 'parentUser']);
    }

    public function updateProfile(array $data)
    {
        $this->update($data);
        return $this;
    }
}
