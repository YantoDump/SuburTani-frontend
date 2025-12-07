<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Don't call $request->authenticate(); that uses local DB

        $response = \Illuminate\Support\Facades\Http::post(env('BACKEND_URL') . '/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            $token = $response->json('token');
            session(['api_token' => $token]);

            // Fetch user details
            $userResponse = \Illuminate\Support\Facades\Http::withToken($token)->get(env('BACKEND_URL') . '/user');
            
            if ($userResponse->successful()) {
                session(['user' => $userResponse->json()]);
            } else {
                 // Fallback if /user fails?
                 // session(['user' => ['role' => 'user']]); // Not safe
                 return back()->withErrors(['email' => 'Failed to retrieve user details.']);
            }

            $request->session()->regenerate();

            if (session('user.role') === 'admin') {
                return redirect()->route('products.index');
            }

            return redirect()->intended(route('dashboard', absolute: false));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (session('api_token')) {
            \Illuminate\Support\Facades\Http::withToken(session('api_token'))
                ->get(env('BACKEND_URL') . '/logout');
        }

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

