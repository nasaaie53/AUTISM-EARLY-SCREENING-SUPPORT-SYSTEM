<?php

namespace App\Http\Controllers;

use App\Models\ChildProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $children = $user->isParent()
            ? $user->childProfiles()->orderByDesc('is_primary')->latest()->get()
            : collect();

        $primaryChild = $children->firstWhere('is_primary', true) ?? $children->first();

        return view('profile.index', [
            'user' => $user,
            'children' => $children,
            'primaryChild' => $primaryChild,
        ]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'confirmed', Rules\Password::min(8)],
        ];

        if ($user->isParent()) {
            $rules['relationship'] = ['required', 'string', 'max:50'];
        } else {
            $rules['ngo_name'] = ['required', 'string', 'max:150'];
            $rules['registration_no'] = ['required', 'string', 'max:60'];
            $rules['address'] = ['required', 'string', 'max:255'];
            $rules['services_description'] = ['nullable', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->city = $validated['city'];

        if ($user->isParent()) {
            $user->relationship = $validated['relationship'];
        } else {
            $user->ngo_name = $validated['ngo_name'];
            $user->registration_no = $validated['registration_no'];
            $user->address = $validated['address'];
            $user->services_description = $validated['services_description'] ?? null;
        }

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return to_route('profile.index')->with('status', 'Profile updated successfully.');
    }

    public function destroyAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('auth.register')->with('status', 'Your account and associated profile records have been deleted.');
    }

    public function storeChild(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isParent(), 403);

        $validated = $request->validate([
            'child_name' => ['required', 'string', 'max:120'],
            'my_kid_no' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'support_level' => ['required', 'string', 'max:80'],
            'developmental_notes' => ['nullable', 'string', 'max:2000'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $makePrimary = (bool) ($validated['is_primary'] ?? false) || $user->childProfiles()->count() === 0;
        if ($makePrimary) {
            $user->childProfiles()->update(['is_primary' => false]);
        }

        $code = 'CHD-' . date('Y') . '-' . str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
        while (ChildProfile::where('child_code', $code)->exists()) {
            $code = 'CHD-' . date('Y') . '-' . Str::upper(Str::random(4));
        }

        $user->childProfiles()->create([
            'child_code' => $code,
            'child_name' => $validated['child_name'],
            'my_kid_no' => $validated['my_kid_no'] ?? null,
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'support_level' => $validated['support_level'],
            'developmental_notes' => $validated['developmental_notes'] ?? null,
            'is_primary' => $makePrimary,
        ]);

        return to_route('profile.index')->with('status', 'Child profile added successfully.');
    }

    public function editChild(Request $request, ChildProfile $childProfile): View
    {
        $user = $request->user();
        abort_unless($user->isParent() && $childProfile->user_id === $user->id, 403);

        return view('profile.edit', [
            'user' => $user,
            'child' => $childProfile,
        ]);
    }

    public function updateChild(Request $request, ChildProfile $childProfile): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isParent() && $childProfile->user_id === $user->id, 403);

        $validated = $request->validate([
            'child_name' => ['required', 'string', 'max:120'],
            'my_kid_no' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'support_level' => ['required', 'string', 'max:80'],
            'developmental_notes' => ['nullable', 'string', 'max:2000'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $makePrimary = (bool) ($validated['is_primary'] ?? false);
        if ($makePrimary) {
            $user->childProfiles()->where('id', '!=', $childProfile->id)->update(['is_primary' => false]);
        }

        $childProfile->update([
            'child_name' => $validated['child_name'],
            'my_kid_no' => $validated['my_kid_no'] ?? null,
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'support_level' => $validated['support_level'],
            'developmental_notes' => $validated['developmental_notes'] ?? null,
            'is_primary' => $makePrimary || $childProfile->is_primary,
        ]);

        return to_route('profile.index')->with('status', "Updated {$childProfile->child_name}'s profile.");
    }

    public function setPrimary(Request $request, ChildProfile $childProfile): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isParent() && $childProfile->user_id === $user->id, 403);

        $user->childProfiles()->update(['is_primary' => false]);
        $childProfile->update(['is_primary' => true]);

        return to_route('profile.index')->with('status', "{$childProfile->child_name} is now set as active child profile.");
    }

    public function destroyChild(Request $request, ChildProfile $childProfile): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isParent() && $childProfile->user_id === $user->id, 403);

        $wasPrimary = $childProfile->is_primary;
        $name = $childProfile->child_name;
        $childProfile->delete();

        if ($wasPrimary) {
            $nextChild = $user->childProfiles()->first();
            $nextChild?->update(['is_primary' => true]);
        }

        return to_route('profile.index')->with('status', "Deleted {$name}'s profile.");
    }
}