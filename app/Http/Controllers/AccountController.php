<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    private function guard()
    {
        foreach (['admin', 'teacher', 'parent'] as $g) {
            if (Auth::guard($g)->check()) return $g;
        }
        return null;
    }

    public function show()
    {
        $guard = $this->guard();
        $user  = Auth::guard($guard)->user();
        return view('account.show', compact('user', 'guard'));
    }

    public function update(Request $request)
    {
        $guard = $this->guard();
        $user  = Auth::guard($guard)->user();

        $request->validate([
            'name'             => 'required|string|max:100',
            'email'            => 'required|email|max:100',
            'password'         => ['nullable','string','min:8','regex:/[A-Z]/','regex:/[0-9]/'],
            'phone_number'     => ['nullable','string','digits_between:10,12'],
            'profile_picture'  => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
            'relationship'     => ['nullable','string','max:50'],
            'address'          => ['nullable','string','max:255'],
            'emergency_contact_name'  => ['nullable','string','max:100'],
            'emergency_contact_phone' => ['nullable','string','digits_between:10,12'],
        ], [
            'password.regex'              => 'Password must contain at least one uppercase letter and one number.',
            'phone_number.digits_between' => 'Phone number must be between 10 and 12 digits.',
        ]);

        $nameField = match($guard) {
            'admin'   => 'admin_name',
            'teacher' => 'teacher_name',
            'parent'  => 'parent_name',
        };

        $data = [$nameField => $request->name, 'email' => $request->email];

        if ($guard !== 'admin') {
            $data['phone_number'] = $request->phone_number;
        }
        if ($guard === 'parent') {
            $data['relationship']             = $request->relationship;
            $data['address']                  = $request->address;
            $data['emergency_contact_name']   = $request->emergency_contact_name;
            $data['emergency_contact_phone']  = $request->emergency_contact_phone;
        }
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('profiles', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Account updated successfully.');
    }
}
