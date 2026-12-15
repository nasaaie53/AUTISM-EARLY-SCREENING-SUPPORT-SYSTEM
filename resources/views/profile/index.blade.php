@extends('layouts.app')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" style="margin-bottom: 16px;">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 16px;">
            <strong>Please check the highlighted fields:</strong>
            <ul style="margin: 6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($user->isParent())
        <div class="card" style="margin-bottom: 18px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h2 class="section-title" style="margin-bottom: 4px;">Borang Permohonan Pendaftaran OKU — BPPOKU (Pindaan 2019)</h2>
                    <p style="margin: 0; font-size: 13px; color: var(--muted);">
                        Bahagian A: Biodata Pemohon / Wakil / Waris Terdekat & Maklumat Profil Kanak-Kanak
                    </p>
                </div>
                <span class="badge {{ $user->mykad_no && $user->nok_full_name ? 'badge-low' : 'badge-moderate' }}">
                    {{ $user->mykad_no && $user->nok_full_name ? 'BPPOKU Bahagian A Lengkap' : 'Lengkapkan Maklumat BPPOKU' }}
                </span>
            </div>
        </div>
    @endif

    @php
        $accountHasErrors = $errors->hasAny([
            'name', 'email', 'phone', 'city', 'relationship', 'password',
            'bppoku_state', 'bppoku_district', 'bppoku_reg_no', 'bppoku_reg_type', 'bppoku_old_reg_no', 'bppoku_reg_date',
            'mykad_no', 'army_ic_no', 'marital_status', 'children_count', 'home_phone', 'office_phone',
            'mailing_address', 'mailing_city', 'mailing_postcode', 'mailing_state',
            'education_level', 'education_other', 'field_of_study', 'institution_name',
            'employment_sector', 'employment_status', 'occupation', 'employer_name', 'employer_phone',
            'employer_address', 'employer_city', 'employer_postcode', 'employer_state', 'monthly_income',
            'other_income_source', 'seeking_job',
            'nok_mykad_no', 'nok_passport_no', 'nok_full_name', 'nok_nationality_type', 'nok_nationality_other',
            'nok_relationship', 'nok_relationship_other', 'nok_occupation', 'nok_monthly_income',
            'nok_permanent_address', 'nok_permanent_postcode', 'nok_permanent_city', 'nok_permanent_state',
            'nok_home_phone', 'nok_office_phone', 'nok_mobile_phone', 'nok_email',
            'nok_mailing_address', 'nok_mailing_postcode', 'nok_mailing_city', 'nok_mailing_state',
            'ngo_name', 'registration_no', 'address', 'services_description',
        ]);

        $childHasErrors = $errors->hasAny([
            'child_name', 'my_kid_no', 'birth_cert_no', 'oku_reg_no', 'date_of_birth', 'gender',
            'support_level', 'oku_subcategory', 'func_mobility', 'func_daily_living',
            'func_communication', 'func_behavior', 'school_placement', 'school_name', 'developmental_notes',
        ]);
    @endphp

    <div class="grid-2" style="align-items: start;">
        {{-- LEFT COLUMN: READ-ONLY VIEW BY DEFAULT + EDITABLE FORM ONLY WHEN EDIT CLICKED --}}
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 14px; flex-wrap: wrap;">
                <div>
                    <h3 class="section-title" style="margin-bottom: 4px;">
                        {{ $user->isParent() ? 'Bahagian A: Biodata Pemohon / Ibu Bapa / Penjaga' : 'NGO Organization Profile' }}
                    </h3>
                    <p style="margin: 0; font-size: 13px; color: var(--muted);">
                        Role: <strong>{{ $user->isParent() ? 'Parent / Guardian' : 'NGO Partner' }}</strong>
                    </p>
                </div>

                <button type="button" id="toggle-account-edit-btn" class="btn btn-primary" style="padding: 7px 14px; font-size: 13px; {{ $accountHasErrors ? 'display: none;' : '' }}">
                    Edit Profile & BPPOKU
                </button>
            </div>

            {{-- READ-ONLY DISPLAY MODE --}}
            <div id="account-readonly-view" style="display: {{ $accountHasErrors ? 'none' : 'grid' }}; gap: 14px;">
                @if ($user->isParent())
                    {{-- Read-only Tab Switcher --}}
                    <div style="display: flex; flex-wrap: wrap; gap: 6px; padding-bottom: 10px; border-bottom: 1px solid var(--border);">
                        <button type="button" class="btn btn-primary ro-tab-btn" data-target="ro-peribadi" style="padding: 6px 12px; font-size: 12px;">
                            1. Pendaftaran & Peribadi
                        </button>
                        <button type="button" class="btn btn-secondary ro-tab-btn" data-target="ro-pendidikan" style="padding: 6px 12px; font-size: 12px;">
                            2. Pendidikan
                        </button>
                        <button type="button" class="btn btn-secondary ro-tab-btn" data-target="ro-pekerjaan" style="padding: 6px 12px; font-size: 12px;">
                            3. Pekerjaan
                        </button>
                        <button type="button" class="btn btn-secondary ro-tab-btn" data-target="ro-waris" style="padding: 6px 12px; font-size: 12px;">
                            4. Waris Terdekat
                        </button>
                    </div>

                    {{-- READ-ONLY TAB 1: PENDAFTARAN & PERIBADI --}}
                    <div id="ro-peribadi" class="ro-tab-panel" style="display: grid; gap: 10px; font-size: 13px;">
                        <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 10px; padding: 12px; display: grid; gap: 8px;">
                            <strong style="color: var(--primary);">Maklumat Pendaftaran (BPPOKU)</strong>
                            <div class="grid-2">
                                <div><span style="color: var(--muted);">1. Negeri:</span> <strong>{{ $user->bppoku_state ?: '-' }}</strong></div>
                                <div><span style="color: var(--muted);">2. Daerah:</span> <strong>{{ $user->bppoku_district ?: '-' }}</strong></div>
                            </div>
                            <div class="grid-2">
                                <div><span style="color: var(--muted);">3. No. Pendaftaran:</span> <strong>{{ $user->bppoku_reg_no ?: '-' }}</strong></div>
                                <div><span style="color: var(--muted);">4. Jenis Pendaftaran:</span> <strong>{{ $user->bppoku_reg_type ?: '-' }}</strong></div>
                            </div>
                            <div class="grid-2">
                                <div><span style="color: var(--muted);">No. Pendaftaran Lama:</span> <strong>{{ $user->bppoku_old_reg_no ?: '-' }}</strong></div>
                                <div><span style="color: var(--muted);">5. Tarikh Daftar:</span> <strong>{{ $user->bppoku_reg_date?->format('d M Y') ?: '-' }}</strong></div>
                            </div>
                        </div>

                        <strong style="color: var(--primary); margin-top: 4px;">Maklumat Peribadi Pemohon</strong>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">1. No. MyKad / MyKid:</span> <strong>{{ $user->mykad_no ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">2. No. KP Tentera:</span> <strong>{{ $user->army_ic_no ?: '-' }}</strong></div>
                        </div>
                        <div><span style="color: var(--muted);">3. Nama Penuh:</span> <strong>{{ $user->name }}</strong></div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">4. Status Perkahwinan:</span> <strong>{{ $user->marital_status ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">5. Bilangan Anak:</span> <strong>{{ $user->children_count !== null ? $user->children_count . ' orang' : '-' }}</strong></div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">Hubungan:</span> <strong>{{ $user->relationship ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">6. No. Tel. Rumah:</span> <strong>{{ $user->home_phone ?: '-' }}</strong></div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">7. No. Tel. Pejabat:</span> <strong>{{ $user->office_phone ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">8. No. Tel. Bimbit:</span> <strong>{{ $user->phone ?: '-' }}</strong></div>
                        </div>
                        <div><span style="color: var(--muted);">9. Alamat E-mel:</span> <strong>{{ $user->email }}</strong></div>
                        <div><span style="color: var(--muted);">10. Alamat Surat-Menyurat:</span> <strong>{{ $user->mailing_address ?: '-' }}</strong></div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">11. Bandar:</span> <strong>{{ $user->city ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">12. Poskod:</span> <strong>{{ $user->mailing_postcode ?: '-' }}</strong></div>
                        </div>
                        <div><span style="color: var(--muted);">13. Negeri:</span> <strong>{{ $user->mailing_state ?: '-' }}</strong></div>
                    </div>

                    {{-- READ-ONLY TAB 2: PENDIDIKAN --}}
                    <div id="ro-pendidikan" class="ro-tab-panel" style="display: none; gap: 10px; font-size: 13px;">
                        <strong style="color: var(--primary);">Maklumat Pendidikan Pemohon</strong>
                        <div>
                            <span style="color: var(--muted);">1. Tahap Pendidikan:</span>
                            <strong>{{ $user->education_level ?: '-' }}</strong>
                            @if ($user->education_other)
                                <span>({{ $user->education_other }})</span>
                            @endif
                        </div>
                        <div><span style="color: var(--muted);">2. Bidang Pengajian:</span> <strong>{{ $user->field_of_study ?: '-' }}</strong></div>
                        <div><span style="color: var(--muted);">3. Nama Institusi:</span> <strong>{{ $user->institution_name ?: '-' }}</strong></div>
                    </div>

                    {{-- READ-ONLY TAB 3: PEKERJAAN --}}
                    <div id="ro-pekerjaan" class="ro-tab-panel" style="display: none; gap: 10px; font-size: 13px;">
                        <strong style="color: var(--primary);">Maklumat Pekerjaan Pemohon</strong>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">1. Sektor Pekerjaan:</span> <strong>{{ $user->employment_sector ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">2. Status Pekerjaan:</span> <strong>{{ $user->employment_status ?: '-' }}</strong></div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">3. Pekerjaan:</span> <strong>{{ $user->occupation ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">4. Nama Majikan:</span> <strong>{{ $user->employer_name ?: '-' }}</strong></div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">5. No. Tel. Majikan:</span> <strong>{{ $user->employer_phone ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">6. Alamat Majikan:</span> <strong>{{ $user->employer_address ?: '-' }}</strong></div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">7. Bandar:</span> <strong>{{ $user->employer_city ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">8. Poskod:</span> <strong>{{ $user->employer_postcode ?: '-' }}</strong></div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">9. Negeri:</span> <strong>{{ $user->employer_state ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">10. Pendapatan Sebulan:</span> <strong>{{ $user->monthly_income ?: '-' }}</strong></div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">11. Sumber Pendapatan Lain:</span> <strong>{{ $user->other_income_source ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">12. Mencari Pekerjaan:</span> <strong>{{ $user->seeking_job ?: '-' }}</strong></div>
                        </div>
                    </div>

                    {{-- READ-ONLY TAB 4: WARIS TERDEKAT --}}
                    <div id="ro-waris" class="ro-tab-panel" style="display: none; gap: 10px; font-size: 13px;">
                        <strong style="color: var(--primary);">Maklumat Waris Terdekat (Next of Kin)</strong>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">1. No. MyKad Waris:</span> <strong>{{ $user->nok_mykad_no ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">2. No. Pasport:</span> <strong>{{ $user->nok_passport_no ?: '-' }}</strong></div>
                        </div>
                        <div><span style="color: var(--muted);">3. Nama Penuh Waris:</span> <strong>{{ $user->nok_full_name ?: '-' }}</strong></div>
                        <div class="grid-2">
                            <div>
                                <span style="color: var(--muted);">4. Warganegara:</span>
                                <strong>{{ $user->nok_nationality_type ?: '-' }}</strong>
                                @if ($user->nok_nationality_other) ({{ $user->nok_nationality_other }}) @endif
                            </div>
                            <div>
                                <span style="color: var(--muted);">5. Hubungan:</span>
                                <strong>{{ $user->nok_relationship ?: '-' }}</strong>
                                @if ($user->nok_relationship_other) ({{ $user->nok_relationship_other }}) @endif
                            </div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">6. Pekerjaan Waris:</span> <strong>{{ $user->nok_occupation ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">7. Pendapatan Sebulan:</span> <strong>{{ $user->nok_monthly_income ?: '-' }}</strong></div>
                        </div>
                        <div><span style="color: var(--muted);">8. Alamat Tetap:</span> <strong>{{ $user->nok_permanent_address ?: '-' }}</strong></div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">9–10. Poskod & Bandar:</span> <strong>{{ trim(($user->nok_permanent_postcode ?? '') . ' ' . ($user->nok_permanent_city ?? '')) ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">11. Negeri (Tetap):</span> <strong>{{ $user->nok_permanent_state ?: '-' }}</strong></div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">12. Tel. Rumah:</span> <strong>{{ $user->nok_home_phone ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">13. Tel. Pejabat:</span> <strong>{{ $user->nok_office_phone ?: '-' }}</strong></div>
                        </div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">14. Tel. Bimbit:</span> <strong>{{ $user->nok_mobile_phone ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">15. E-mel Waris:</span> <strong>{{ $user->nok_email ?: '-' }}</strong></div>
                        </div>
                        <div><span style="color: var(--muted);">16. Alamat Surat-Menyurat:</span> <strong>{{ $user->nok_mailing_address ?: '-' }}</strong></div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">17–18. Poskod & Bandar:</span> <strong>{{ trim(($user->nok_mailing_postcode ?? '') . ' ' . ($user->nok_mailing_city ?? '')) ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">19. Negeri (Surat-Menyurat):</span> <strong>{{ $user->nok_mailing_state ?: '-' }}</strong></div>
                        </div>
                    </div>
                @else
                    {{-- NGO READ-ONLY SUMMARY --}}
                    <div style="display: grid; gap: 10px; font-size: 13px;">
                        <div><span style="color: var(--muted);">Contact Person:</span> <strong>{{ $user->name }}</strong></div>
                        <div><span style="color: var(--muted);">Email:</span> <strong>{{ $user->email }}</strong></div>
                        <div class="grid-2">
                            <div><span style="color: var(--muted);">Phone:</span> <strong>{{ $user->phone ?: '-' }}</strong></div>
                            <div><span style="color: var(--muted);">City:</span> <strong>{{ $user->city ?: '-' }}</strong></div>
                        </div>
                        <div><span style="color: var(--muted);">Organization Name:</span> <strong>{{ $user->ngo_name ?: '-' }}</strong></div>
                        <div><span style="color: var(--muted);">ROS / Registration No.:</span> <strong>{{ $user->registration_no ?: '-' }}</strong></div>
                        <div><span style="color: var(--muted);">Center Address:</span> <strong>{{ $user->address ?: '-' }}</strong></div>
                        <div><span style="color: var(--muted);">Services Offered:</span> <strong>{{ $user->services_description ?: '-' }}</strong></div>
                    </div>
                @endif
            </div>

            {{-- EDITABLE FORM MODE (HIDDEN UNTIL "Edit Profile & BPPOKU" IS CLICKED) --}}
            <form id="account-edit-form" method="POST" action="{{ route('profile.account.update') }}" style="display: {{ $accountHasErrors ? 'grid' : 'none' }}; gap: 14px;">
                @csrf
                @method('PUT')

                @if ($user->isParent())
                    {{-- BPPOKU Section Switcher Tabs --}}
                    <div style="display: flex; flex-wrap: wrap; gap: 6px; padding-bottom: 10px; border-bottom: 1px solid var(--border);">
                        <button type="button" class="btn btn-primary bppoku-tab-btn" data-tab="tab-peribadi" style="padding: 6px 12px; font-size: 12px;">
                            1. Pendaftaran & Peribadi
                        </button>
                        <button type="button" class="btn btn-secondary bppoku-tab-btn" data-tab="tab-pendidikan" style="padding: 6px 12px; font-size: 12px;">
                            2. Pendidikan
                        </button>
                        <button type="button" class="btn btn-secondary bppoku-tab-btn" data-tab="tab-pekerjaan" style="padding: 6px 12px; font-size: 12px;">
                            3. Pekerjaan
                        </button>
                        <button type="button" class="btn btn-secondary bppoku-tab-btn" data-tab="tab-waris" style="padding: 6px 12px; font-size: 12px;">
                            4. Waris Terdekat
                        </button>
                    </div>

                    {{-- TAB 1: MAKLUMAT PENDAFTARAN & PERIBADI --}}
                    <div id="tab-peribadi" class="bppoku-tab-panel" style="display: grid; gap: 12px;">
                        <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 10px; padding: 12px; display: grid; gap: 10px;">
                            <strong style="font-size: 13px; color: var(--primary);">Maklumat Pendaftaran (BPPOKU)</strong>
                            <div class="grid-2">
                                <div>
                                    <label class="label">1. Negeri</label>
                                    <select class="input" name="bppoku_state">
                                        <option value="">-- Pilih Negeri --</option>
                                        @foreach ($options['states'] as $state)
                                            <option value="{{ $state }}" @selected(old('bppoku_state', $user->bppoku_state) === $state)>{{ $state }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="label">2. Daerah</label>
                                    <input class="input" type="text" name="bppoku_district" value="{{ old('bppoku_district', $user->bppoku_district) }}" placeholder="cth: Johor Bahru">
                                </div>
                            </div>
                            <div class="grid-2">
                                <div>
                                    <label class="label">3. No. Pendaftaran (Jika Ada)</label>
                                    <input class="input" type="text" name="bppoku_reg_no" value="{{ old('bppoku_reg_no', $user->bppoku_reg_no) }}" placeholder="Untuk Kegunaan Pejabat / Sedia Ada">
                                </div>
                                <div>
                                    <label class="label">4. Jenis Pendaftaran</label>
                                    <select class="input" name="bppoku_reg_type">
                                        <option value="">-- Pilih Jenis Pendaftaran --</option>
                                        @foreach ($options['reg_types'] as $type)
                                            <option value="{{ $type }}" @selected(old('bppoku_reg_type', $user->bppoku_reg_type) === $type)>{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="grid-2">
                                <div>
                                    <label class="label">No. Pendaftaran Lama / Sedia Ada</label>
                                    <input class="input" type="text" name="bppoku_old_reg_no" value="{{ old('bppoku_old_reg_no', $user->bppoku_old_reg_no) }}" placeholder="Jika Pendaftaran Semula / Penggantian">
                                </div>
                                <div>
                                    <label class="label">5. Tarikh Daftar</label>
                                    <input class="input" type="date" name="bppoku_reg_date" value="{{ old('bppoku_reg_date', $user->bppoku_reg_date?->format('Y-m-d')) }}">
                                </div>
                            </div>
                        </div>

                        <strong style="font-size: 13px; color: var(--primary); margin-top: 4px;">Maklumat Peribadi Pemohon</strong>
                        <div class="grid-2">
                            <div>
                                <label class="label">1. No. MyKad / MyKid</label>
                                <input class="input" type="text" name="mykad_no" value="{{ old('mykad_no', $user->mykad_no) }}" placeholder="cth: 900101-01-1234">
                            </div>
                            <div>
                                <label class="label">2. No. KP Tentera (Jika Ada)</label>
                                <input class="input" type="text" name="army_ic_no" value="{{ old('army_ic_no', $user->army_ic_no) }}">
                            </div>
                        </div>

                        <div>
                            <label class="label">3. Nama Penuh *</label>
                            <input class="input" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">4. Status Perkahwinan</label>
                                <select class="input" name="marital_status">
                                    <option value="">-- Pilih Status --</option>
                                    @foreach ($options['marital_statuses'] as $ms)
                                        <option value="{{ $ms }}" @selected(old('marital_status', $user->marital_status) === $ms)>{{ $ms }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">5. Bilangan Anak (Orang)</label>
                                <input class="input" type="number" min="0" max="30" name="children_count" value="{{ old('children_count', $user->children_count) }}">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">Hubungan Dengan Kanak-Kanak *</label>
                                <select class="input" name="relationship" required>
                                    @foreach (['Mother', 'Father', 'Guardian', 'Family Caregiver'] as $rel)
                                        <option value="{{ $rel }}" @selected(old('relationship', $user->relationship) === $rel)>{{ $rel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">6. No. Telefon Rumah</label>
                                <input class="input" type="text" name="home_phone" value="{{ old('home_phone', $user->home_phone) }}">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">7. No. Telefon Pejabat</label>
                                <input class="input" type="text" name="office_phone" value="{{ old('office_phone', $user->office_phone) }}">
                            </div>
                            <div>
                                <label class="label">8. No. Telefon Bimbit *</label>
                                <input class="input" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required>
                            </div>
                        </div>

                        <div>
                            <label class="label">9. Alamat E-mel *</label>
                            <input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div>
                            <label class="label">10. Alamat Surat-Menyurat</label>
                            <input class="input" type="text" name="mailing_address" value="{{ old('mailing_address', $user->mailing_address) }}" placeholder="No. Rumah, Jalan, Taman / Kampung">
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">11. Bandar *</label>
                                <input class="input" type="text" name="city" value="{{ old('city', $user->city) }}" required>
                            </div>
                            <div>
                                <label class="label">12. Poskod</label>
                                <input class="input" type="text" name="mailing_postcode" value="{{ old('mailing_postcode', $user->mailing_postcode) }}" maxlength="10">
                            </div>
                        </div>

                        <div>
                            <label class="label">13. Negeri</label>
                            <select class="input" name="mailing_state">
                                <option value="">-- Pilih Negeri --</option>
                                @foreach ($options['states'] as $state)
                                    <option value="{{ $state }}" @selected(old('mailing_state', $user->mailing_state) === $state)>{{ $state }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- TAB 2: MAKLUMAT PENDIDIKAN --}}
                    <div id="tab-pendidikan" class="bppoku-tab-panel" style="display: none; gap: 12px;">
                        <strong style="font-size: 13px; color: var(--primary);">Maklumat Pendidikan Pemohon</strong>
                        <div>
                            <label class="label">1. Tahap Pendidikan</label>
                            <select class="input" name="education_level">
                                <option value="">-- Pilih Tahap Pendidikan --</option>
                                @foreach ($options['education_levels'] as $edu)
                                    <option value="{{ $edu }}" @selected(old('education_level', $user->education_level) === $edu)>{{ $edu }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="label">Lain-lain Tahap Pendidikan (Nyatakan jika berkenaan)</label>
                            <input class="input" type="text" name="education_other" value="{{ old('education_other', $user->education_other) }}">
                        </div>
                        <div>
                            <label class="label">2. Bidang Pengajian (Nyatakan)</label>
                            <input class="input" type="text" name="field_of_study" value="{{ old('field_of_study', $user->field_of_study) }}" placeholder="cth: Sains Komputer / Kejuruteraan / Perakaunan">
                        </div>
                        <div>
                            <label class="label">3. Nama Institusi</label>
                            <input class="input" type="text" name="institution_name" value="{{ old('institution_name', $user->institution_name) }}">
                        </div>
                    </div>

                    {{-- TAB 3: MAKLUMAT PEKERJAAN --}}
                    <div id="tab-pekerjaan" class="bppoku-tab-panel" style="display: none; gap: 12px;">
                        <strong style="font-size: 13px; color: var(--primary);">Maklumat Pekerjaan Pemohon</strong>
                        <div class="grid-2">
                            <div>
                                <label class="label">1. Sektor Pekerjaan</label>
                                <select class="input" name="employment_sector">
                                    <option value="">-- Pilih Sektor --</option>
                                    @foreach ($options['employment_sectors'] as $sec)
                                        <option value="{{ $sec }}" @selected(old('employment_sector', $user->employment_sector) === $sec)>{{ $sec }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">2. Status Pekerjaan</label>
                                <select class="input" name="employment_status">
                                    <option value="">-- Pilih Status --</option>
                                    @foreach ($options['employment_statuses'] as $st)
                                        <option value="{{ $st }}" @selected(old('employment_status', $user->employment_status) === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">3. Pekerjaan</label>
                                <input class="input" type="text" name="occupation" value="{{ old('occupation', $user->occupation) }}">
                            </div>
                            <div>
                                <label class="label">4. Nama Majikan</label>
                                <input class="input" type="text" name="employer_name" value="{{ old('employer_name', $user->employer_name) }}">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">5. No. Tel. Majikan</label>
                                <input class="input" type="text" name="employer_phone" value="{{ old('employer_phone', $user->employer_phone) }}">
                            </div>
                            <div>
                                <label class="label">6. Alamat Majikan</label>
                                <input class="input" type="text" name="employer_address" value="{{ old('employer_address', $user->employer_address) }}">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">7. Bandar (Majikan)</label>
                                <input class="input" type="text" name="employer_city" value="{{ old('employer_city', $user->employer_city) }}">
                            </div>
                            <div>
                                <label class="label">8. Poskod (Majikan)</label>
                                <input class="input" type="text" name="employer_postcode" value="{{ old('employer_postcode', $user->employer_postcode) }}" maxlength="10">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">9. Negeri (Majikan)</label>
                                <select class="input" name="employer_state">
                                    <option value="">-- Pilih Negeri --</option>
                                    @foreach ($options['states'] as $state)
                                        <option value="{{ $state }}" @selected(old('employer_state', $user->employer_state) === $state)>{{ $state }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">10. Pendapatan Sebulan (RM)</label>
                                <select class="input" name="monthly_income">
                                    <option value="">-- Pilih Julat Pendapatan --</option>
                                    @foreach ($options['income_tiers'] as $inc)
                                        <option value="{{ $inc }}" @selected(old('monthly_income', $user->monthly_income) === $inc)>{{ $inc }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">11. Sumber Pendapatan Lain (Perkeso, Pencen, dsb.)</label>
                                <input class="input" type="text" name="other_income_source" value="{{ old('other_income_source', $user->other_income_source) }}">
                            </div>
                            <div>
                                <label class="label">12. Memerlukan / Sedang Mencari Pekerjaan?</label>
                                <select class="input" name="seeking_job">
                                    <option value="">-- Pilih --</option>
                                    <option value="Ya" @selected(old('seeking_job', $user->seeking_job) === 'Ya')>Ya</option>
                                    <option value="Tidak" @selected(old('seeking_job', $user->seeking_job) === 'Tidak')>Tidak</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- TAB 4: MAKLUMAT WARIS TERDEKAT --}}
                    <div id="tab-waris" class="bppoku-tab-panel" style="display: none; gap: 12px;">
                        <strong style="font-size: 13px; color: var(--primary);">Maklumat Waris Terdekat (Next of Kin)</strong>
                        <div class="grid-2">
                            <div>
                                <label class="label">1. No. MyKad Waris</label>
                                <input class="input" type="text" name="nok_mykad_no" value="{{ old('nok_mykad_no', $user->nok_mykad_no) }}" placeholder="cth: 880505-01-5678">
                            </div>
                            <div>
                                <label class="label">2. No. Pasport (Jika Bukan Warganegara)</label>
                                <input class="input" type="text" name="nok_passport_no" value="{{ old('nok_passport_no', $user->nok_passport_no) }}">
                            </div>
                        </div>

                        <div>
                            <label class="label">3. Nama Penuh Waris</label>
                            <input class="input" type="text" name="nok_full_name" value="{{ old('nok_full_name', $user->nok_full_name) }}">
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">4. Warganegara</label>
                                <select class="input" name="nok_nationality_type">
                                    <option value="">-- Pilih --</option>
                                    <option value="Malaysia" @selected(old('nok_nationality_type', $user->nok_nationality_type) === 'Malaysia')>Malaysia</option>
                                    <option value="Lain-lain" @selected(old('nok_nationality_type', $user->nok_nationality_type) === 'Lain-lain')>Lain-lain</option>
                                </select>
                            </div>
                            <div>
                                <label class="label">Warganegara Lain-lain (Nyatakan)</label>
                                <input class="input" type="text" name="nok_nationality_other" value="{{ old('nok_nationality_other', $user->nok_nationality_other) }}">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">5. Hubungan</label>
                                <select class="input" name="nok_relationship">
                                    <option value="">-- Pilih Hubungan --</option>
                                    @foreach ($options['nok_relationships'] as $nokRel)
                                        <option value="{{ $nokRel }}" @selected(old('nok_relationship', $user->nok_relationship) === $nokRel)>{{ $nokRel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">Hubungan Lain-lain (Nyatakan)</label>
                                <input class="input" type="text" name="nok_relationship_other" value="{{ old('nok_relationship_other', $user->nok_relationship_other) }}">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">6. Pekerjaan Waris</label>
                                <input class="input" type="text" name="nok_occupation" value="{{ old('nok_occupation', $user->nok_occupation) }}">
                            </div>
                            <div>
                                <label class="label">7. Pendapatan Sebulan Waris (RM)</label>
                                <select class="input" name="nok_monthly_income">
                                    <option value="">-- Pilih Julat Pendapatan --</option>
                                    @foreach ($options['income_tiers'] as $inc)
                                        <option value="{{ $inc }}" @selected(old('nok_monthly_income', $user->nok_monthly_income) === $inc)>{{ $inc }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="label">8. Alamat Tetap Waris</label>
                            <input class="input" type="text" name="nok_permanent_address" value="{{ old('nok_permanent_address', $user->nok_permanent_address) }}">
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">9. Poskod (Tetap)</label>
                                <input class="input" type="text" name="nok_permanent_postcode" value="{{ old('nok_permanent_postcode', $user->nok_permanent_postcode) }}" maxlength="10">
                            </div>
                            <div>
                                <label class="label">10. Bandar (Tetap)</label>
                                <input class="input" type="text" name="nok_permanent_city" value="{{ old('nok_permanent_city', $user->nok_permanent_city) }}">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">11. Negeri (Tetap)</label>
                                <select class="input" name="nok_permanent_state">
                                    <option value="">-- Pilih Negeri --</option>
                                    @foreach ($options['states'] as $state)
                                        <option value="{{ $state }}" @selected(old('nok_permanent_state', $user->nok_permanent_state) === $state)>{{ $state }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">12. No. Tel. Rumah</label>
                                <input class="input" type="text" name="nok_home_phone" value="{{ old('nok_home_phone', $user->nok_home_phone) }}">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">13. No. Tel. Pejabat</label>
                                <input class="input" type="text" name="nok_office_phone" value="{{ old('nok_office_phone', $user->nok_office_phone) }}">
                            </div>
                            <div>
                                <label class="label">14. No. Tel. Bimbit</label>
                                <input class="input" type="text" name="nok_mobile_phone" value="{{ old('nok_mobile_phone', $user->nok_mobile_phone) }}">
                            </div>
                        </div>

                        <div>
                            <label class="label">15. Alamat E-mel Waris</label>
                            <input class="input" type="email" name="nok_email" value="{{ old('nok_email', $user->nok_email) }}">
                        </div>

                        <div>
                            <label class="label">16. Alamat Surat-Menyurat Waris (Jika Berbeza)</label>
                            <input class="input" type="text" name="nok_mailing_address" value="{{ old('nok_mailing_address', $user->nok_mailing_address) }}">
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">17. Poskod (Surat-Menyurat)</label>
                                <input class="input" type="text" name="nok_mailing_postcode" value="{{ old('nok_mailing_postcode', $user->nok_mailing_postcode) }}" maxlength="10">
                            </div>
                            <div>
                                <label class="label">18. Bandar (Surat-Menyurat)</label>
                                <input class="input" type="text" name="nok_mailing_city" value="{{ old('nok_mailing_city', $user->nok_mailing_city) }}">
                            </div>
                        </div>

                        <div>
                            <label class="label">19. Negeri (Surat-Menyurat)</label>
                            <select class="input" name="nok_mailing_state">
                                <option value="">-- Pilih Negeri --</option>
                                @foreach ($options['states'] as $state)
                                    <option value="{{ $state }}" @selected(old('nok_mailing_state', $user->nok_mailing_state) === $state)>{{ $state }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @else
                    {{-- NGO Account Form --}}
                    <div>
                        <label class="label">Contact Person Name</label>
                        <input class="input" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div>
                        <label class="label">Email Address</label>
                        <input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="grid-2">
                        <div>
                            <label class="label">Phone Number</label>
                            <input class="input" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required>
                        </div>
                        <div>
                            <label class="label">City</label>
                            <input class="input" type="text" name="city" value="{{ old('city', $user->city) }}" required>
                        </div>
                    </div>
                    <div>
                        <label class="label">Organization Name</label>
                        <input class="input" type="text" name="ngo_name" value="{{ old('ngo_name', $user->ngo_name) }}" required>
                    </div>
                    <div>
                        <label class="label">ROS / Registration Number</label>
                        <input class="input" type="text" name="registration_no" value="{{ old('registration_no', $user->registration_no) }}" required>
                    </div>
                    <div>
                        <label class="label">Center Address</label>
                        <input class="input" type="text" name="address" value="{{ old('address', $user->address) }}" required>
                    </div>
                    <div>
                        <label class="label">Services Offered</label>
                        <textarea class="textarea" name="services_description">{{ old('services_description', $user->services_description) }}</textarea>
                    </div>
                @endif

                <div style="border-top: 1px solid var(--border); padding-top: 12px;">
                    <strong style="font-size: 13px; color: var(--muted);">Tukar Kata Laluan (Optional)</strong>
                    <div class="grid-2" style="margin-top: 8px;">
                        <div>
                            <label class="label">New Password</label>
                            <input class="input" type="password" name="password" autocomplete="new-password" placeholder="Biarkan kosong jika kekal">
                        </div>
                        <div>
                            <label class="label">Confirm New Password</label>
                            <input class="input" type="password" name="password_confirmation" autocomplete="new-password">
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-primary">Save Profile & BPPOKU Details</button>
                    <button type="button" id="cancel-account-edit-btn" class="btn btn-secondary">Cancel</button>
                </div>
            </form>

            <hr style="border: 0; border-top: 1px solid var(--border); margin: 20px 0;">

            <form method="POST" action="{{ route('profile.account.destroy') }}" onsubmit="return confirm('Delete your account and all child/screening records permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Account</button>
            </form>
        </div>

        {{-- RIGHT COLUMN: READ-ONLY REGISTERED CHILDREN + COLLAPSIBLE ADD CHILD FORM --}}
        @if ($user->isParent())
            <div style="display: grid; gap: 18px;">
                {{-- REGISTERED CHILDREN LIST (ALWAYS READ-ONLY UNTIL EDIT CLICKED) --}}
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 12px; flex-wrap: wrap;">
                        <h3 class="section-title" style="margin: 0;">Registered Children ({{ $children->count() }})</h3>
                        <button type="button" id="toggle-add-child-btn" class="btn btn-primary" style="padding: 7px 14px; font-size: 13px;">
                            + Add Child Profile
                        </button>
                    </div>

                    @forelse ($children as $child)
                        <div style="border: 1px solid var(--border); border-radius: 12px; padding: 14px; margin-bottom: 12px; background: #fff;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap;">
                                <div style="display: grid; gap: 4px; font-size: 13px;">
                                    <div>
                                        <strong style="font-size: 15px;">{{ $child->child_name }}</strong>
                                        <span style="font-size: 12px; color: var(--muted);">({{ $child->child_code }})</span>
                                        @if ($child->is_primary)
                                            <span class="badge badge-low" style="margin-left: 6px;">Primary</span>
                                        @endif
                                    </div>
                                    <div style="color: var(--muted);">
                                        DOB: <strong>{{ $child->date_of_birth?->format('d M Y') }}</strong> ({{ $child->date_of_birth?->age }} yrs) • Gender: <strong>{{ $child->gender }}</strong>
                                    </div>
                                    <div>
                                        <span style="color: var(--muted);">MyKid:</span> <strong>{{ $child->my_kid_no ?: '-' }}</strong>
                                        • <span style="color: var(--muted);">Sijil Lahir:</span> <strong>{{ $child->birth_cert_no ?: '-' }}</strong>
                                        • <span style="color: var(--muted);">No. OKU:</span> <strong>{{ $child->oku_reg_no ?: '-' }}</strong>
                                    </div>
                                    <div>
                                        <span style="color: var(--muted);">Status:</span> <strong>{{ $child->support_level }}</strong>
                                        @if ($child->oku_subcategory)
                                            • <span style="color: var(--muted);">Sub-Kategori BPPOKU:</span> <strong>{{ $child->oku_subcategory }}</strong>
                                        @endif
                                    </div>
                                    @if ($child->func_mobility || $child->func_daily_living || $child->func_communication || $child->func_behavior)
                                        <div style="font-size: 12px; color: var(--muted); margin-top: 2px;">
                                            <strong>Kefungsian (Bhg. G):</strong>
                                            Pergerakan: {{ $child->func_mobility ?: '-' }} |
                                            Aktiviti Harian: {{ $child->func_daily_living ?: '-' }} |
                                            Komunikasi: {{ $child->func_communication ?: '-' }} |
                                            Tingkah Laku: {{ $child->func_behavior ?: '-' }}
                                        </div>
                                    @endif
                                    @if ($child->school_placement || $child->school_name)
                                        <div style="font-size: 12px; color: var(--muted);">
                                            <strong>Persekolahan (Bhg. K):</strong> {{ $child->school_placement ?: '-' }}
                                            @if ($child->school_name) ({{ $child->school_name }}) @endif
                                        </div>
                                    @endif
                                    @if ($child->developmental_notes)
                                        <div style="font-size: 12px; color: var(--muted);">
                                            <strong>Notes:</strong> {{ $child->developmental_notes }}
                                        </div>
                                    @endif
                                </div>

                                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                    @unless ($child->is_primary)
                                        <form method="POST" action="{{ route('profile.children.primary', $child) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;">Set Primary</button>
                                        </form>
                                    @endunless
                                    <a href="{{ route('profile.children.edit', $child) }}" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">Edit</a>
                                    <form method="POST" action="{{ route('profile.children.destroy', $child) }}" onsubmit="return confirm('Delete {{ $child->child_name }}\'s profile?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="margin: 0; font-size: 14px; color: var(--muted);">
                            No child profile added yet. Click <strong>+ Add Child Profile</strong> to register a child.
                        </p>
                    @endforelse
                </div>

                {{-- ADD CHILD FORM (HIDDEN BY DEFAULT UNLESS "+ Add Child Profile" CLICKED OR VALIDATION ERROR) --}}
                <div id="add-child-card" class="card" style="display: {{ $childHasErrors ? 'block' : 'none' }};">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <div>
                            <h3 class="section-title" style="margin-bottom: 4px;">Add Child Profile (Maklumat Kanak-Kanak & BPPOKU)</h3>
                            <p style="margin: 0; font-size: 13px; color: var(--muted);">
                                Register your child's identity along with key BPPOKU disability & functioning details.
                            </p>
                        </div>
                        <button type="button" id="cancel-add-child-btn" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;">Close</button>
                    </div>

                    <form method="POST" action="{{ route('profile.children.store') }}" style="display: grid; gap: 12px;">
                        @csrf
                        <div>
                            <label class="label">Child Full Name *</label>
                            <input class="input" type="text" name="child_name" value="{{ old('child_name') }}" required>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">No. MyKid</label>
                                <input class="input" type="text" name="my_kid_no" value="{{ old('my_kid_no') }}" placeholder="cth: 210514-01-1234">
                            </div>
                            <div>
                                <label class="label">No. Sijil Kelahiran</label>
                                <input class="input" type="text" name="birth_cert_no" value="{{ old('birth_cert_no') }}" placeholder="cth: DK 123456">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">Date of Birth *</label>
                                <input class="input" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
                            </div>
                            <div>
                                <label class="label">Gender *</label>
                                <select class="input" name="gender" required>
                                    <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                                    <option value="Female" @selected(old('gender') === 'Female')>Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">Support / Diagnosis Status *</label>
                                <select class="input" name="support_level" required>
                                    @foreach (['Not Yet Diagnosed', 'Suspected ASD (Pending Assessment)', 'Level 1 - Requiring Support', 'Level 2 - Requiring Substantial Support', 'Level 3 - Requiring Very Substantial Support'] as $lvl)
                                        <option value="{{ $lvl }}" @selected(old('support_level') === $lvl)>{{ $lvl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">Sub-Kategori OKU Pembelajaran (BPPOKU Bhg. E)</label>
                                <select class="input" name="oku_subcategory">
                                    @foreach ($options['oku_subcategories'] as $sub)
                                        <option value="{{ $sub }}" @selected(old('oku_subcategory') === $sub)>{{ $sub }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="label">No. Pendaftaran OKU Anak (Jika Sudah Berdaftar)</label>
                            <input class="input" type="text" name="oku_reg_no" value="{{ old('oku_reg_no') }}" placeholder="cth: LD010121000123">
                        </div>

                        <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 10px; padding: 12px; display: grid; gap: 10px;">
                            <strong style="font-size: 13px; color: var(--primary);">Tahap Kefungsian Kanak-Kanak (BPPOKU Bahagian G)</strong>
                            <div class="grid-2">
                                <div>
                                    <label class="label">I. Masalah Pergerakan</label>
                                    <select class="input" name="func_mobility">
                                        <option value="">-- Pilih --</option>
                                        @foreach ($options['functioning_levels'] as $fl)
                                            <option value="{{ $fl }}" @selected(old('func_mobility') === $fl)>{{ $fl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="label">II. Mengurus Aktiviti Harian</label>
                                    <select class="input" name="func_daily_living">
                                        <option value="">-- Pilih --</option>
                                        @foreach ($options['functioning_levels'] as $fl)
                                            <option value="{{ $fl }}" @selected(old('func_daily_living') === $fl)>{{ $fl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="grid-2">
                                <div>
                                    <label class="label">III. Kaedah Berkomunikasi</label>
                                    <select class="input" name="func_communication">
                                        <option value="">-- Pilih --</option>
                                        @foreach ($options['functioning_levels'] as $fl)
                                            <option value="{{ $fl }}" @selected(old('func_communication') === $fl)>{{ $fl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="label">IV. Masalah Tingkah Laku</label>
                                    <select class="input" name="func_behavior">
                                        <option value="">-- Pilih --</option>
                                        @foreach ($options['functioning_levels'] as $fl)
                                            <option value="{{ $fl }}" @selected(old('func_behavior') === $fl)>{{ $fl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div>
                                <label class="label">Penempatan Persekolahan (BPPOKU Bhg. K)</label>
                                <select class="input" name="school_placement">
                                    <option value="">-- Pilih Penempatan --</option>
                                    @foreach ($options['school_placements'] as $sp)
                                        <option value="{{ $sp }}" @selected(old('school_placement') === $sp)>{{ $sp }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">Nama Sekolah / Pusat EIP (Jika Ada)</label>
                                <input class="input" type="text" name="school_name" value="{{ old('school_name') }}">
                            </div>
                        </div>

                        <div>
                            <label class="label">Developmental / Clinical Notes</label>
                            <textarea class="textarea" name="developmental_notes" rows="2" placeholder="Speech milestones, sensory notes, or therapy notes...">{{ old('developmental_notes') }}</textarea>
                        </div>

                        <label style="display: flex; align-items: center; gap: 8px; font-size: 13px;">
                            <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary'))>
                            Set as active primary child profile
                        </label>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn btn-primary">Save Child Profile</button>
                            <button type="button" id="cancel-add-child-btn-bottom" class="btn btn-secondary">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <script>
        // Toggle Account Read-Only vs Edit Mode
        const editAccountBtn = document.getElementById('toggle-account-edit-btn');
        const cancelAccountBtn = document.getElementById('cancel-account-edit-btn');
        const readonlyView = document.getElementById('account-readonly-view');
        const editForm = document.getElementById('account-edit-form');

        if (editAccountBtn && readonlyView && editForm) {
            editAccountBtn.addEventListener('click', () => {
                readonlyView.style.display = 'none';
                editForm.style.display = 'grid';
                editAccountBtn.style.display = 'none';
            });
        }

        if (cancelAccountBtn && readonlyView && editForm && editAccountBtn) {
            cancelAccountBtn.addEventListener('click', () => {
                editForm.style.display = 'none';
                readonlyView.style.display = 'grid';
                editAccountBtn.style.display = 'inline-block';
            });
        }

        // Read-Only Tabs Switcher
        document.querySelectorAll('.ro-tab-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.ro-tab-btn').forEach((b) => {
                    b.classList.remove('btn-primary');
                    b.classList.add('btn-secondary');
                });
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-primary');

                document.querySelectorAll('.ro-tab-panel').forEach((panel) => {
                    panel.style.display = 'none';
                });
                const target = document.getElementById(btn.dataset.target);
                if (target) {
                    target.style.display = 'grid';
                }
            });
        });

        // Edit Mode Tabs Switcher
        document.querySelectorAll('.bppoku-tab-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.bppoku-tab-btn').forEach((b) => {
                    b.classList.remove('btn-primary');
                    b.classList.add('btn-secondary');
                });
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-primary');

                document.querySelectorAll('.bppoku-tab-panel').forEach((panel) => {
                    panel.style.display = 'none';
                });
                const target = document.getElementById(btn.dataset.tab);
                if (target) {
                    target.style.display = 'grid';
                }
            });
        });

        // Toggle Add Child Card
        const toggleAddChildBtn = document.getElementById('toggle-add-child-btn');
        const addChildCard = document.getElementById('add-child-card');
        const closeAddChildBtns = [
            document.getElementById('cancel-add-child-btn'),
            document.getElementById('cancel-add-child-btn-bottom'),
        ];

        if (toggleAddChildBtn && addChildCard) {
            toggleAddChildBtn.addEventListener('click', () => {
                addChildCard.style.display = addChildCard.style.display === 'none' ? 'block' : 'none';
            });
        }

        closeAddChildBtns.forEach((btn) => {
            if (btn && addChildCard) {
                btn.addEventListener('click', () => {
                    addChildCard.style.display = 'none';
                });
            }
        });
    </script>
@endsection