<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}
    public function login()
    {
        // dd(Auth::check());
        // dd(Auth::user());
        // dd(auth()->user());
        return view('auth.login');
    }

    public function handleLogin(Request $request)
    {
        ['email' => $email, 'password' => $password] = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $status = Auth::attempt(['email' => $email, 'password' => $password]);
        if ($status) {
            $user = Auth::user();
            $role = $user->role;
            return redirect()->intended($role === 'ADMIN' ? '/admin' : '/');
            // $urlNext = $request->next ?? '/';
            // return redirect($urlNext);
        }
        return back()->with('msg', 'Email hoặc mật khẩu không chính xác');
    }

    public function handleLogout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
