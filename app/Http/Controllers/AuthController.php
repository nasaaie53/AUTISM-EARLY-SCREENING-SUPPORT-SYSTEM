<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $role = $user->user_role ?? $user->role ?? 'parent';

        // Automatic role-based redirection
        $redirectRoute = match ($role) {
            'ngo' => route('profile.index'),
            'healthcare_admin' => route('profile.index'),
            default => route('profile.index'),
        };

        return redirect()->intended($redirectRoute)
            ->with('status', 'Welcome back, '.$user->name.'!');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_role' => ['required', Rule::in(['parent', 'ngo', 'healthcare_admin'])],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],

            // Parent-specific fields
            'relationship' => ['required_if:user_role,parent', 'nullable', 'string', 'max:50'],

            // NGO-specific fields
            'ngo_name' => ['required_if:user_role,ngo', 'nullable', 'string', 'max:150'],
            'registration_no' => ['required_if:user_role,ngo', 'nullable', 'string', 'max:60'],
            'address' => ['required_if:user_role,ngo', 'nullable', 'string', 'max:255'],
            'services_description' => ['nullable', 'string', 'max:2000'],

            // Healthcare Admin-specific fields
            'organization' => ['required_if:user_role,healthcare_admin', 'nullable', 'string', 'max:150'],
        ], [
            'relationship.required_if' => 'Please select your relationship to the child.',
            'ngo_name.required_if' => 'Please enter your NGO / organization name.',
            'registration_no.required_if' => 'Please enter your NGO registration number (e.g., ROS / SSM).',
            'address.required_if' => 'Please enter your NGO street address.',
            'organization.required_if' => 'Please enter your Clinic / Hospital / Center name.',
        ]);

        // Keep both `role` and `user_role` synced in MySQL
        $data['role'] = $data['user_role'];

        if ($data['user_role'] === 'parent') {
            $data['ngo_name'] = null;
            $data['registration_no'] = null;
            $data['address'] = null;
            $data['services_description'] = null;
            $data['organization'] = null;
        } elseif ($data['user_role'] === 'ngo') {
            $data['relationship'] = null;
            $data['organization'] = null;
        } else {
            // healthcare_admin
            $data['relationship'] = null;
            $data['ngo_name'] = null;
            $data['address'] = null;
            $data['services_description'] = null;
        }

        $user = User::create($data);

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return to_route('profile.index')
            ->with('status', 'Account created successfully! Welcome to AutismCare Portal.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('auth.login')->with('status', 'You have been logged out.');
    }

    public function forgot()
    {
        return view('auth.forgot');
    }

    public function emailResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));

        return back()->with('status', 'If this account exists, a reset link has been sent.');
    }

    public function reset(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email', '')]);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],
        ]);

        $status = Password::reset($data, function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });

        if ($status !== Password::PasswordReset) {
            return back()->withErrors(['email' => __($status)])->withInput($request->only('email'));
        }

        return to_route('auth.login')->with('status', 'Your password was reset. Please sign in.');
    }
}