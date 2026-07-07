<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function loginForm(): View
    {
        return \view('auth.login');
    }

    public function registerForm(): View
    {
        return \view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'unique:users,email', 'max:50'],
            'password' => ['required', 'string', 'max:16', 'confirmed'],
        ], [
            'email.unique' => 'Esse e-mail já está cadastrado!',
            'password.confirmed' => 'As senhas são divergentes',
        ]);
        $newUser = User::query()->create($validated);
        Auth::login($newUser);
        $request->session()->regenerate();

        return to_route('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:50'],
            'password' => ['required', 'string', 'max:16'],
        ]);
        if (! Auth::attempt($validated)) {
            return back()->withErrors([
                'error' => 'Email ou Senha de acesso inválidos',
            ]);
        }
        $request->session()->regenerate();

        return to_route('animal.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->regenerate();

        return to_route('login');
    }
}
