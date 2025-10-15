<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle login request
    public function login(Request $request)
{
    $request->validate([
        'login' => 'required',  // can be email or username
        'password' => 'required',
    ]);

    $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    $credentials = [
        $loginType => $request->login,
        'password' => $request->password,
    ];

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();
        $role = $user->role;
        
        // Debug: Log the user and role
        \Log::info('User logged in: ' . $user->name . ' with role: ' . $role);
        
        if ($role === 'admin') {
            \Log::info('Redirecting admin to admin dashboard');
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'responder') {
            \Log::info('Redirecting responder to responder dashboard');
            return redirect()->route('responder.dashboard');
        } else {
            \Log::info('Redirecting user to regular dashboard');
            return redirect()->route('dashboard');
        }
    }

    return back()->withErrors([
        'login' => 'Invalid login credentials.',
    ]);
}
    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
