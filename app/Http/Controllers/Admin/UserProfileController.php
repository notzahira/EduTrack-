<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\ParentUser;
use App\Models\Admin;

class UserProfileController extends Controller
{
    public function show(string $role, int $id)
    {
        $user = match($role) {
            'Teacher' => Teacher::findOrFail($id),
            'Parent'  => ParentUser::with('children.schoolClass')->findOrFail($id),
            'Admin'   => Admin::findOrFail($id),
            default   => abort(404),
        };
        return view('admin.users.profile', compact('user', 'role'));
    }
}
