<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
public function showLogin()
{
return view('auth.login');
}


public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required','email'],
        'password' => ['required','string'],
    ]);

    $remember = $request->boolean('remember');

    if (Auth::attempt($credentials, $remember)) {
        $request->session()->regenerate();
        return redirect()->intended('/redirect-role');
    }

    // Common error message (email ya password galat ho to)
    return back()->with('login_error', 'Email or Password is incorrect')->onlyInput('email');
}



public function logout(Request $request)
{
Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();
return redirect('/');
}


public function roleRedirect()
{
$role = auth()->user()->role;
return match ($role) {
'admin' => redirect()->route('admin.home'),
'manager' => redirect()->route('manager.dashboard'),
'teacher' => redirect()->route('teacher.dashboard'),
default => redirect()->route('student.dashboard'),
};
}
}
