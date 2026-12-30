<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Maximum failed login attempts allowed per minute per email + IP combination.
     */
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const DECAY_SECONDS = 60;

    /**
     * Show the login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRouteName());
        }

        return view('auth.login');
    }

    /**
     * Handle an authentication attempt with rate limiting, session regeneration,
     * and generic credential errors (no email enumeration).
     */
    public function login(Request $request): RedirectResponse|Response
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            event(new Lockout($request));

            $seconds = RateLimiter::availableIn($throttleKey);
            $message = "Too many login attempts. Please try again in {$seconds} seconds.";

            $errorBag = (new ViewErrorBag())->put('default', new MessageBag(['email' => $message]));
            $request->session()->flash('errors', $errorBag);
            $request->flashOnly(['email']);

            return response()->view('auth.login', ['errors' => $errorBag], 429);
        }

        $normalizedCredentials = [
            'email' => Str::lower(trim($credentials['email'])),
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($normalizedCredentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);

            // Prevent session fixation by regenerating the session ID upon authentication
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()
                    ->intended(route('dashboard'))
                    ->with('success', 'Welcome back, ' . $user->name . '!');
            }

            return redirect()
                ->route($user->dashboardRouteName())
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

        // Generic error message that never reveals whether the email exists
        throw ValidationException::withMessages([
            'email' => 'Invalid email or password.',
        ]);
    }

    /**
     * Show the public customer registration form.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRouteName());
        }

        return view('auth.register');
    }

    /**
     * Register a new customer account.
     * Public registration is strictly locked to the 'customer' role.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->letters()->mixedCase()->numbers(),
            ],
        ]);

        $user = new User();
        $user->name = trim($validated['name']);
        $user->email = Str::lower(trim($validated['email']));
        $user->password = Hash::make($validated['password']);
        // Force customer role regardless of any client-supplied fields
        $user->role = User::ROLE_CUSTOMER;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Welcome to GardenCare, ' . $user->name . '! Your customer account has been created.');
    }

    /**
     * Log the authenticated user out and invalidate their session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'You have been safely logged out.');
    }

    /**
     * Build the rate limiting throttle key from normalized email and client IP.
     */
    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower((string) $request->input('email')) . '|' . $request->ip());
    }
}
