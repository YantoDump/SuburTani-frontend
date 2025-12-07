<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $response = \Illuminate\Support\Facades\Http::post(env('BACKEND_URL') . '/register', [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'password_confirmation' => $request->password_confirmation,
        ]);

        if ($response->successful()) {
            // Auto Login
            $loginResponse = \Illuminate\Support\Facades\Http::post(env('BACKEND_URL') . '/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);

            if ($loginResponse->successful()) {
                $token = $loginResponse->json('token');
                session(['api_token' => $token]);
                
                $userResponse = \Illuminate\Support\Facades\Http::withToken($token)->get(env('BACKEND_URL') . '/user');
                if ($userResponse->successful()) {
                    session(['user' => $userResponse->json()]);
                }

                return redirect(route('dashboard', absolute: false));
            }
            
            // If auto-login fails, redirect to login
            return redirect(route('login'));
        }

        return back()->withErrors($response->json('errors') ?? ['email' => 'Registration failed']);
    }
}
