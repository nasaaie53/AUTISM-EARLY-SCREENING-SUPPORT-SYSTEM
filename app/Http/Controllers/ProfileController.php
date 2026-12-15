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
            'options' => $this->bppokuOptions(),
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
            $rules = array_merge($rules, [
                'relationship' => ['required', 'string', 'max:50'],
                // BPPOKU Header
                'bppoku_state' => ['nullable', 'string', 'max:60'],
                'bppoku_district' => ['nullable', 'string', 'max:80'],
                'bppoku_reg_no' => ['nullable', 'string', 'max:60'],
                'bppoku_reg_type' => ['nullable', 'string', 'max:80'],
                'bppoku_old_reg_no' => ['nullable', 'string', 'max:60'],
                'bppoku_reg_date' => ['nullable', 'date'],
                // Bahagian A: Maklumat Peribadi
                'mykad_no' => ['nullable', 'string', 'max:20', 'regex:/^(\d{6}-?\d{2}-?\d{4})?$/'],
                'army_ic_no' => ['nullable', 'string', 'max:30'],
                'marital_status' => ['nullable', 'string', 'max:40'],
                'children_count' => ['nullable', 'integer', 'min:0', 'max:30'],
                'home_phone' => ['nullable', 'string', 'max:30'],
                'office_phone' => ['nullable', 'string', 'max:30'],
                'mailing_address' => ['nullable', 'string', 'max:255'],
                'mailing_city' => ['nullable', 'string', 'max:100'],
                'mailing_postcode' => ['nullable', 'string', 'max:10'],
                'mailing_state' => ['nullable', 'string', 'max:60'],
                // Bahagian A: Maklumat Pendidikan
                'education_level' => ['nullable', 'string', 'max:80'],
                'education_other' => ['nullable', 'string', 'max:100'],
                'field_of_study' => ['nullable', 'string', 'max:120'],
                'institution_name' => ['nullable', 'string', 'max:150'],
                // Bahagian A: Maklumat Pekerjaan
                'employment_sector' => ['nullable', 'string', 'max:80'],
                'employment_status' => ['nullable', 'string', 'max:80'],
                'occupation' => ['nullable', 'string', 'max:120'],
                'employer_name' => ['nullable', 'string', 'max:150'],
                'employer_phone' => ['nullable', 'string', 'max:30'],
                'employer_address' => ['nullable', 'string', 'max:255'],
                'employer_city' => ['nullable', 'string', 'max:100'],
                'employer_postcode' => ['nullable', 'string', 'max:10'],
                'employer_state' => ['nullable', 'string', 'max:60'],
                'monthly_income' => ['nullable', 'string', 'max:60'],
                'other_income_source' => ['nullable', 'string', 'max:150'],
                'seeking_job' => ['nullable', Rule::in(['Ya', 'Tidak'])],
                // Bahagian A: Maklumat Waris Terdekat
                'nok_mykad_no' => ['nullable', 'string', 'max:20', 'regex:/^(\d{6}-?\d{2}-?\d{4})?$/'],
                'nok_passport_no' => ['nullable', 'string', 'max:30'],
                'nok_full_name' => ['nullable', 'string', 'max:120'],
                'nok_nationality_type' => ['nullable', 'string', 'max:30'],
                'nok_nationality_other' => ['nullable', 'string', 'max:80'],
                'nok_relationship' => ['nullable', 'string', 'max:50'],
                'nok_relationship_other' => ['nullable', 'string', 'max:80'],
                'nok_occupation' => ['nullable', 'string', 'max:120'],
                'nok_monthly_income' => ['nullable', 'string', 'max:60'],
                'nok_permanent_address' => ['nullable', 'string', 'max:255'],
                'nok_permanent_postcode' => ['nullable', 'string', 'max:10'],
                'nok_permanent_city' => ['nullable', 'string', 'max:100'],
                'nok_permanent_state' => ['nullable', 'string', 'max:60'],
                'nok_home_phone' => ['nullable', 'string', 'max:30'],
                'nok_office_phone' => ['nullable', 'string', 'max:30'],
                'nok_mobile_phone' => ['nullable', 'string', 'max:30'],
                'nok_email' => ['nullable', 'email', 'max:255'],
                'nok_mailing_address' => ['nullable', 'string', 'max:255'],
                'nok_mailing_postcode' => ['nullable', 'string', 'max:10'],
                'nok_mailing_city' => ['nullable', 'string', 'max:100'],
                'nok_mailing_state' => ['nullable', 'string', 'max:60'],
            ]);
        } else {
            $rules['ngo_name'] = ['required', 'string', 'max:150'];
            $rules['registration_no'] = ['required', 'string', 'max:60'];
            $rules['address'] = ['required', 'string', 'max:255'];
            $rules['services_description'] = ['nullable', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules, [
            'mykad_no.regex' => 'No. MyKad mesti mengikut format 12 digit (cth: 900101-01-1234 atau 900101011234).',
            'nok_mykad_no.regex' => 'No. MyKad Waris mesti mengikut format 12 digit (cth: 900101-01-1234 atau 900101011234).',
        ]);

        $password = $validated['password'] ?? null;
        unset($validated['password']);

        $user->fill($validated);

        if (! empty($password)) {
            $user->password = $password;
        }

        $user->save();

        return to_route('profile.index')->with('status', 'Profile & BPPOKU details updated successfully.');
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

        $validated = $this->validateChild($request);

        $makePrimary = (bool) ($validated['is_primary'] ?? false) || $user->childProfiles()->count() === 0;
        if ($makePrimary) {
            $user->childProfiles()->update(['is_primary' => false]);
        }

        $code = 'CHD-'.date('Y').'-'.str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
        while (ChildProfile::where('child_code', $code)->exists()) {
            $code = 'CHD-'.date('Y').'-'.Str::upper(Str::random(4));
        }

        $user->childProfiles()->create([
            'child_code' => $code,
            'child_name' => $validated['child_name'],
            'my_kid_no' => $validated['my_kid_no'] ?? null,
            'birth_cert_no' => $validated['birth_cert_no'] ?? null,
            'oku_reg_no' => $validated['oku_reg_no'] ?? null,
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'support_level' => $validated['support_level'],
            'oku_subcategory' => $validated['oku_subcategory'] ?? null,
            'func_mobility' => $validated['func_mobility'] ?? null,
            'func_daily_living' => $validated['func_daily_living'] ?? null,
            'func_communication' => $validated['func_communication'] ?? null,
            'func_behavior' => $validated['func_behavior'] ?? null,
            'school_placement' => $validated['school_placement'] ?? null,
            'school_name' => $validated['school_name'] ?? null,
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
            'options' => $this->bppokuOptions(),
        ]);
    }

    public function updateChild(Request $request, ChildProfile $childProfile): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isParent() && $childProfile->user_id === $user->id, 403);

        $validated = $this->validateChild($request);

        $makePrimary = (bool) ($validated['is_primary'] ?? false);
        if ($makePrimary) {
            $user->childProfiles()->where('id', '!=', $childProfile->id)->update(['is_primary' => false]);
        }

        $childProfile->update([
            'child_name' => $validated['child_name'],
            'my_kid_no' => $validated['my_kid_no'] ?? null,
            'birth_cert_no' => $validated['birth_cert_no'] ?? null,
            'oku_reg_no' => $validated['oku_reg_no'] ?? null,
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'support_level' => $validated['support_level'],
            'oku_subcategory' => $validated['oku_subcategory'] ?? null,
            'func_mobility' => $validated['func_mobility'] ?? null,
            'func_daily_living' => $validated['func_daily_living'] ?? null,
            'func_communication' => $validated['func_communication'] ?? null,
            'func_behavior' => $validated['func_behavior'] ?? null,
            'school_placement' => $validated['school_placement'] ?? null,
            'school_name' => $validated['school_name'] ?? null,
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

    private function validateChild(Request $request): array
    {
        return $request->validate([
            'child_name' => ['required', 'string', 'max:120'],
            'my_kid_no' => ['nullable', 'string', 'max:30'],
            'birth_cert_no' => ['nullable', 'string', 'max:40'],
            'oku_reg_no' => ['nullable', 'string', 'max:60'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'support_level' => ['required', 'string', 'max:80'],
            'oku_subcategory' => ['nullable', 'string', 'max:100'],
            'func_mobility' => ['nullable', 'string', 'max:60'],
            'func_daily_living' => ['nullable', 'string', 'max:60'],
            'func_communication' => ['nullable', 'string', 'max:60'],
            'func_behavior' => ['nullable', 'string', 'max:60'],
            'school_placement' => ['nullable', 'string', 'max:100'],
            'school_name' => ['nullable', 'string', 'max:150'],
            'developmental_notes' => ['nullable', 'string', 'max:2000'],
            'is_primary' => ['nullable', 'boolean'],
        ]);
    }

    private function bppokuOptions(): array
    {
        return [
            'states' => [
                'Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan',
                'Pahang', 'Perak', 'Perlis', 'Pulau Pinang', 'Sabah',
                'Sarawak', 'Selangor', 'Terengganu',
                'W.P. Kuala Lumpur', 'W.P. Labuan', 'W.P. Putrajaya',
            ],
            'reg_types' => [
                'Pendaftaran Baharu',
                'Pendaftaran Semula',
                'Perubahan Kategori & Sub Kategori OKU',
                'Penggantian Kad',
            ],
            'marital_statuses' => [
                'Tidak Berkahwin',
                'Berkahwin',
                'Balu/Duda',
                'Bercerai',
                'Berpisah',
                'Tiada Maklumat',
            ],
            'education_levels' => [
                'Tidak bersekolah',
                'Pra-Sekolah',
                'Sekolah Rendah',
                'Sekolah Menengah',
                'Kolej Vokasional/Teknik',
                'Sijil',
                'Diploma',
                'Sarjana Muda',
                'Sarjana',
                'Doktor Falsafah',
                'Lain-lain',
            ],
            'employment_sectors' => [
                'Kerajaan',
                'Badan berkanun',
                'Swasta',
                'Pertubuhan Bukan Kerajaan',
                'Bekerja sendiri',
                'Tidak Berkenaan',
            ],
            'employment_statuses' => [
                'Tidak Bekerja',
                'Majikan',
                'Pekerja Kerajaan',
                'Pekerja Swasta',
                'Bekerja Sendiri',
                'Pesara',
            ],
            'income_tiers' => [
                'Di bawah RM500.00',
                'RM500.00 - RM999.00',
                'RM1,000.00 - RM1,999.00',
                'RM2,000.00 - RM2,999.00',
                'RM3,000.00 - RM3,999.00',
                'RM4,000.00 dan ke atas',
            ],
            'nok_relationships' => [
                'Ibu',
                'Bapa',
                'Suami/Isteri',
                'Penjaga',
                'Saudara kandung',
                'Lain-lain',
            ],
            'oku_subcategories' => [
                'Belum Disahkan',
                'Autisme - Ringan (Level 1)',
                'Autisme - Sederhana (Level 2)',
                'Autisme - Teruk (Level 3)',
                'Global Developmental Delay (GDD)',
                'Attention Deficit Hyperactivity Disorder (ADHD)',
                'Intelektual',
                'Specific LD (Dyslexia / Dyscalculia / Dysgraphia)',
            ],
            'functioning_levels' => [
                'Tiada',
                'Perlu bantuan separa',
                'Perlu bantuan sepenuhnya',
            ],
            'school_placements' => [
                'Belum Berkenaan (Bawah Umur Persekolahan)',
                'Sekolah Pendidikan Khas',
                'Program Pendidikan Khas Integrasi (PPKI)',
                'Program Pendidikan Inklusif',
            ],
        ];
    }
}
