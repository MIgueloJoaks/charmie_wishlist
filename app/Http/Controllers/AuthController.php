<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the login screen.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('wishlist.index');
        }

        $users = User::query()->select(['id', 'name', 'email'])->get();

        return view('auth.login', [
            'users' => $users,
        ]);
    }

    /**
     * Standard email/password login.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, true)) {
            $request->session()->regenerate();

            return redirect()->intended(route('wishlist.index'));
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden.',
        ])->onlyInput('email');
    }

    /**
     * Couple login requiring password for selected user.
     */
    public function quickLogin(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $user->email, 'password' => $validated['password']], true)) {
            $request->session()->regenerate();

            return redirect()->route('wishlist.index')->with('success', '¡Bienvenid@, ' . $user->name . '! 🎄✨');
        }

        return back()->withErrors([
            'password_' . $user->id => 'Contraseña incorrecta para ' . $user->name . '.',
        ]);
    }

    /**
     * Logout user.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
