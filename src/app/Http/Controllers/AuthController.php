<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * 顯示登入頁面
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * 處理登入
     */
    public function login(Request $request)
    {
        $request->validate([
            'acc' => 'required|string',
            'pass' => 'required|string',
        ]);

        $user = User::where('acc', $request->acc)->first();

        if ($user && Hash::check($request->pass, $user->password)) {
            Auth::login($user);

            // 根據權限導向不同頁面
            return match($user->prio) {
                User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
                User::ROLE_MANAGER => redirect()->route('manager.dashboard'),
                default => redirect()->route('user.dashboard'),
            };
        }

        return back()->withErrors([
            'login' => '帳號或密碼錯誤',
        ]);
    }

    /**
     * 登出
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
