<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class ParentUser extends Authenticatable
{
    use Notifiable;

    protected $table = 'parents';
    protected $primaryKey = 'parent_id';

    protected $fillable = [
        'parent_name', 'email', 'password', 'phone_number',
        'profile_picture', 'relationship', 'address',
        'emergency_contact_name', 'emergency_contact_phone',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function children()
    {
        return $this->hasMany(Student::class, 'parent_id', 'parent_id');
    }
}
