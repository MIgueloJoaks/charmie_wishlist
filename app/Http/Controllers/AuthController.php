<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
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
     * Standard email/password login with Rate Limiting protection.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate('login.email.'.$credentials['email'].'.'.$request->ip());

        // Verificar si se ha superado el límite de intentos (5 intentos permitidos)
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => 'Demasiados intentos fallidos. Por favor espera '.$seconds.' segundos antes de intentar nuevamente.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, true)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return redirect()->intended(route('wishlist.index'));
        }

        // Registrar intento fallido con bloqueo temporal de 60 segundos
        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden.',
        ])->onlyInput('email');
    }

    /**
     * Couple login requiring password for selected user with Rate Limiting protection.
     */
    public function quickLogin(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate('login.user.'.$user->id.'.'.$request->ip());

        // Protección contra fuerza bruta: máximo 5 intentos por minuto
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'password_'.$user->id => 'Demasiados intentos fallidos. Por favor espera '.$seconds.' segundos.',
            ]);
        }

        if (Auth::attempt(['email' => $user->email, 'password' => $validated['password']], true)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return redirect()->route('wishlist.index')->with('success', '¡Bienvenid@, '.$user->name.'! 🎄✨');
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'password_'.$user->id => 'Contraseña incorrecta para '.$user->name.'.',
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
