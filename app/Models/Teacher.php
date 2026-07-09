<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Teacher extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'teacher_id';

    protected $fillable = [
        'teacher_name', 'email', 'password', 'phone_number', 'profile_picture',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function classes()
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id', 'teacher_id');
    }

    public function ieps()
    {
        return $this->hasMany(Iep::class, 'teacher_id', 'teacher_id');
    }

    public function progressEntries()
    {
        return $this->hasMany(ProgressTracking::class, 'teacher_id', 'teacher_id');
    }
}
