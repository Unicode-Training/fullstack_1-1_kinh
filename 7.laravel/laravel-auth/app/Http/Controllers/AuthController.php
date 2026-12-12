<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;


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
        $status = Auth::attempt(['email' => $email, 'password' => $password], $request->remember);
        if ($status) {

            Auth::logoutOtherDevices($password);

            $request->session()->forget('password_hash_web');

            $user = Auth::user();
            $role = $user->role;
            return redirect()->intended($role === 'ADMIN' ? '/admin' : '/');
            // $urlNext = $request->next ?? '/';
            // return redirect($urlNext);
            // return redirect('/');
        }
        return back()->with('msg', 'Email hoặc mật khẩu không chính xác');
    }

    public function handleLogout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function forgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function handleSendEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::ResetLinkSent
            ? back()->with(['msg' => 'Đã gửi email. Vui lòng kiểm tra']) : back()->with(['msg' => 'Có lỗi xảy ra']);
    }

    public function resetPassword(string $token)
    {
        return view('auth.reset-password', compact('token'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        return $status === Password::PasswordReset ? redirect('/') : back()->with('msg', 'Cập nhật mật khẩu thất bại');
    }
}
