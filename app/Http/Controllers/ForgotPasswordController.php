<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Admin;
use App\Models\Teacher;
use App\Models\ParentUser;

class ForgotPasswordController extends Controller
{
    public function show()
    {
        return view('auth.forgot_password');
    }

    /**
     * Find the user across all 3 tables by email.
     */
    public function findUser(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->email;

        $user = Admin::where('email', $email)->first()
             ?? Teacher::where('email', $email)->first()
             ?? ParentUser::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No account found with that email address.']);
        }

        // Generate a simple token and store in session
        $token = Str::random(40);
        session(['reset_token' => $token, 'reset_email' => $email]);

        return redirect()->route('password.reset', ['token' => $token]);
    }

    public function showReset(Request $request, string $token)
    {
        // Verify token matches session
        if (session('reset_token') !== $token) {
            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'Invalid or expired reset link. Please try again.']);
        }

        return view('auth.reset_password', ['token' => $token]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'password' => [
                'required', 'string', 'min:8',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
        ], [
            'password.regex'     => 'Password must contain at least one uppercase letter and one number.',
            'password.confirmed' => 'Passwords do not match.',
            'password.min'       => 'Password must be at least 8 characters.',
        ]);

        if (session('reset_token') !== $request->token) {
            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'Invalid or expired reset link.']);
        }

        $email = session('reset_email');
        $newPassword = Hash::make($request->password);

        // Find and update across all tables
        if ($user = Admin::where('email', $email)->first()) {
            $user->update(['password' => $newPassword]);
        } elseif ($user = Teacher::where('email', $email)->first()) {
            $user->update(['password' => $newPassword]);
        } elseif ($user = ParentUser::where('email', $email)->first()) {
            $user->update(['password' => $newPassword]);
        }

        // Clear session tokens
        session()->forget(['reset_token', 'reset_email']);

        return redirect()->route('login')
            ->with('success', 'Password reset successfully. Please log in.');
    }
}
