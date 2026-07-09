<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\ParentUser;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $teachers = Teacher::when($search, fn($q) => $q->where('teacher_name', 'like', "%{$search}%"))->get()
            ->map(function ($t) {
                $t->role         = 'Teacher';
                $t->display_id   = 'T' . str_pad($t->teacher_id, 3, '0', STR_PAD_LEFT);
                $t->display_name = $t->teacher_name;
                return $t;
            });

        $parents = ParentUser::when($search, fn($q) => $q->where('parent_name', 'like', "%{$search}%"))->get()
            ->map(function ($p) {
                $p->role         = 'Parent';
                $p->display_id   = 'P' . str_pad($p->parent_id, 3, '0', STR_PAD_LEFT);
                $p->display_name = $p->parent_name;
                return $p;
            });

        $admins = Admin::when($search, fn($q) => $q->where('admin_name', 'like', "%{$search}%"))->get()
            ->map(function ($a) {
                $a->role         = 'Admin';
                $a->display_id   = 'A' . str_pad($a->admin_id, 3, '0', STR_PAD_LEFT);
                $a->display_name = $a->admin_name;
                return $a;
            });

        return view('admin.users.index', compact('teachers', 'parents', 'admins'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => null, 'role' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'role'         => 'required|in:Teacher,Parent,Admin',
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|max:100',
            'password'     => [
                'required', 'string', 'min:8',
                'regex:/[A-Z]/', 'regex:/[0-9]/',
            ],
            'phone_number' => ['nullable', 'string', 'digits_between:10,12'],
        ], [
            'password.min'                => 'Password must be at least 8 characters.',
            'password.regex'              => 'Password must contain at least one uppercase letter and one number.',
            'phone_number.digits_between' => 'Phone number must be between 10 and 12 digits.',
        ]);

        $this->createUser($request->role, $request->all());

        return redirect()->route('admin.users.index')->with('success', 'User added successfully.');
    }

    public function edit(string $role, int $id)
    {
        $user = $this->resolveUser($role, $id);
        return view('admin.users.form', compact('user', 'role'));
    }

    public function update(Request $request, string $role, int $id)
    {
        $user = $this->resolveUser($role, $id);

        $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|max:100',
            'password'     => [
                'nullable', 'string', 'min:8',
                'regex:/[A-Z]/', 'regex:/[0-9]/',
            ],
            'phone_number' => ['nullable', 'string', 'digits_between:10,12'],
        ], [
            'password.min'                => 'Password must be at least 8 characters.',
            'password.regex'              => 'Password must contain at least one uppercase letter and one number.',
            'phone_number.digits_between' => 'Phone number must be between 10 and 12 digits.',
        ]);

        $nameField = match($role) {
            'Teacher' => 'teacher_name',
            'Parent'  => 'parent_name',
            default   => 'admin_name',
        };

        $data = [$nameField => $request->name, 'email' => $request->email];

        if ($role !== 'Admin') {
            $data['phone_number'] = $request->phone_number;
        }
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(string $role, int $id)
    {
        $user = $this->resolveUser($role, $id);
        $name = $user->teacher_name ?? $user->parent_name ?? $user->admin_name;
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', "{$name} deleted successfully.");
    }

    private function createUser(string $role, array $data): void
    {
        $password = Hash::make($data['password']);
        match ($role) {
            'Teacher' => Teacher::create([
                'teacher_name' => $data['name'],
                'email'        => $data['email'],
                'password'     => $password,
                'phone_number' => $data['phone_number'] ?? null,
            ]),
            'Parent' => ParentUser::create([
                'parent_name'  => $data['name'],
                'email'        => $data['email'],
                'password'     => $password,
                'phone_number' => $data['phone_number'] ?? null,
            ]),
            'Admin' => Admin::create([
                'admin_name' => $data['name'],
                'email'      => $data['email'],
                'password'   => $password,
            ]),
        };
    }

    private function resolveUser(string $role, int $id)
    {
        return match ($role) {
            'Teacher' => Teacher::findOrFail($id),
            'Parent'  => ParentUser::findOrFail($id),
            'Admin'   => Admin::findOrFail($id),
            default   => abort(404),
        };
    }
}
