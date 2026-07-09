<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRemark extends Model
{
    protected $primaryKey = 'remark_id';

    protected $fillable = [
        'student_id', 'added_by_role', 'added_by_name', 'remark',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}
