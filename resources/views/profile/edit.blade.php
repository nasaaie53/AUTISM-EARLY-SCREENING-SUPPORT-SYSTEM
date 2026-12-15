@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 760px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <div>
                <h2 class="section-title" style="margin-bottom: 4px;">Edit Child Profile: {{ $child->child_name }}</h2>
                <p style="margin: 0; font-size: 13px; color: var(--muted);">Child Code: {{ $child->child_code }}</p>
            </div>
            <a href="{{ route('profile.index') }}" class="btn btn-secondary">Back to Profile</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 14px;">
                <ul style="margin: 0 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.children.update', $child) }}" style="display: grid; gap: 12px;">
            @csrf
            @method('PUT')

            <div>
                <label class="label">Child Full Name *</label>
                <input class="input" type="text" name="child_name" value="{{ old('child_name', $child->child_name) }}" required>
            </div>

            <div class="grid-2">
                <div>
                    <label class="label">No. MyKid</label>
                    <input class="input" type="text" name="my_kid_no" value="{{ old('my_kid_no', $child->my_kid_no) }}">
                </div>
                <div>
                    <label class="label">No. Sijil Kelahiran</label>
                    <input class="input" type="text" name="birth_cert_no" value="{{ old('birth_cert_no', $child->birth_cert_no) }}">
                </div>
            </div>

            <div class="grid-2">
                <div>
                    <label class="label">Date of Birth *</label>
                    <input class="input" type="date" name="date_of_birth" value="{{ old('date_of_birth', $child->date_of_birth?->format('Y-m-d')) }}" required>
                </div>
                <div>
                    <label class="label">Gender *</label>
                    <select class="input" name="gender" required>
                        <option value="Male" @selected(old('gender', $child->gender) === 'Male')>Male</option>
                        <option value="Female" @selected(old('gender', $child->gender) === 'Female')>Female</option>
                    </select>
                </div>
            </div>

            <div class="grid-2">
                <div>
                    <label class="label">Support / Diagnosis Status *</label>
                    <select class="input" name="support_level" required>
                        @foreach (['Not Yet Diagnosed', 'Suspected ASD (Pending Assessment)', 'Level 1 - Requiring Support', 'Level 2 - Requiring Substantial Support', 'Level 3 - Requiring Very Substantial Support'] as $lvl)
                            <option value="{{ $lvl }}" @selected(old('support_level', $child->support_level) === $lvl)>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Sub-Kategori OKU Pembelajaran (BPPOKU Bhg. E)</label>
                    <select class="input" name="oku_subcategory">
                        @foreach ($options['oku_subcategories'] as $sub)
                            <option value="{{ $sub }}" @selected(old('oku_subcategory', $child->oku_subcategory) === $sub)>{{ $sub }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="label">No. Pendaftaran OKU Anak (Jika Sudah Berdaftar)</label>
                <input class="input" type="text" name="oku_reg_no" value="{{ old('oku_reg_no', $child->oku_reg_no) }}">
            </div>

            <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 10px; padding: 12px; display: grid; gap: 10px;">
                <strong style="font-size: 13px; color: var(--primary);">Tahap Kefungsian Kanak-Kanak (BPPOKU Bahagian G)</strong>
                <div class="grid-2">
                    <div>
                        <label class="label">I. Masalah Pergerakan</label>
                        <select class="input" name="func_mobility">
                            <option value="">-- Pilih --</option>
                            @foreach ($options['functioning_levels'] as $fl)
                                <option value="{{ $fl }}" @selected(old('func_mobility', $child->func_mobility) === $fl)>{{ $fl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">II. Mengurus Aktiviti Harian</label>
                        <select class="input" name="func_daily_living">
                            <option value="">-- Pilih --</option>
                            @foreach ($options['functioning_levels'] as $fl)
                                <option value="{{ $fl }}" @selected(old('func_daily_living', $child->func_daily_living) === $fl)>{{ $fl }}</option>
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
                                <option value="{{ $fl }}" @selected(old('func_communication', $child->func_communication) === $fl)>{{ $fl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">IV. Masalah Tingkah Laku</label>
                        <select class="input" name="func_behavior">
                            <option value="">-- Pilih --</option>
                            @foreach ($options['functioning_levels'] as $fl)
                                <option value="{{ $fl }}" @selected(old('func_behavior', $child->func_behavior) === $fl)>{{ $fl }}</option>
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
                            <option value="{{ $sp }}" @selected(old('school_placement', $child->school_placement) === $sp)>{{ $sp }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Nama Sekolah / Pusat EIP</label>
                    <input class="input" type="text" name="school_name" value="{{ old('school_name', $child->school_name) }}">
                </div>
            </div>

            <div>
                <label class="label">Developmental / Clinical Notes</label>
                <textarea class="textarea" name="developmental_notes" rows="3">{{ old('developmental_notes', $child->developmental_notes) }}</textarea>
            </div>

            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px;">
                <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary', $child->is_primary))>
                Set as active primary child profile
            </label>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('profile.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection