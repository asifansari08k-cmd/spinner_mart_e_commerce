<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AuthEnums;
use App\Http\Controllers\Controller;
use App\Http\Requests\AuthRequest;
use App\Repositories\AuthRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        $loginValue = $request->input('phone');
        $loginField = str_contains($loginValue, '@') ? 'email' : 'phone';
        $credentials = [
            $loginField => $loginValue,
            'password' => $request->input('password'),
        ];
        $remember = $request->filled('remember');

        // Attempt login
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // Check if the user is an admin
            if ($user->hasRole(AuthEnums::ADMIN->value)) {
                return redirect()->route('admin.root')->withSuccess('Welcome Admin');
            }

            // Check if the user is a regular user
            if ($user->hasRole(AuthEnums::USER->value)) {
                return redirect()->route('home')->withSuccess('Login successfully');
            }

            // Fallback for users with no valid role
            Auth::logout();

            return back()->withErrors([
                'phone' => 'Unauthorized access'
            ])->onlyInput('phone');
        }

        return back()->withErrors([
            'phone' => 'Invalid credentials. Please check your mobile number or password.'
        ])->onlyInput('phone');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function registerStore(AuthRequest $request)
    {
        $user = AuthRepository::storeByRequest($request);

        if ($user) {
            $user->assignRole(AuthEnums::USER->value);

            // Log the user in after successful registration
            Auth::login($user);

            // Regenerate the session to prevent session fixation attacks
            $request->session()->regenerate();

            return to_route("home")->withSuccess("Registration successful!");
        }

        // If user creation fails, redirect back with an error message
        return to_route("register")->withError("Registration Failed. Please try again.");
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->withSuccess('Logout successfully');
    }
}
