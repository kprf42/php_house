<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View { return view('auth.register'); }
    public function showLogin(): View { return view('auth.login'); }

    public function register(RegisterRequest $request, AuthService $authService): RedirectResponse
    {
        $authService->register($request->validated());
        $request->session()->regenerate();
        return redirect()->route('home')->with('success', 'Регистрация прошла успешно.');
    }

    public function login(LoginRequest $request, AuthService $authService): RedirectResponse
    {
        $authService->login($request->validated(), $request->boolean('remember'));
        $request->session()->regenerate();
        return redirect()->intended(route('home'));
    }

    public function logout(Request $request, AuthService $authService): RedirectResponse
    {
        $authService->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Вы вышли из аккаунта.');
    }
}