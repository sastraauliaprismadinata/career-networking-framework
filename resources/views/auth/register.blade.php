@extends('layouts.guest')

@section('title', 'Register')

@section('hero_title', 'Bangun koneksi untuk masa depan kariermu.')

@section('hero_description', 'Bergabunglah sebagai mahasiswa untuk menunjukkan kemampuanmu, atau sebagai HR untuk
    menemukan kandidat potensial.')

@section('container_class', 'auth-container-wide')

@section('content')

    <div class="auth-card auth-register-card">

        {{-- HEADER REGISTER --}}
        <div class="auth-heading">

            <span class="auth-subtitle">
                MULAI PERJALANANMU
            </span>

            <h2>Buat akun baru</h2>

            <p>
                Lengkapi informasi berikut untuk bergabung
                dengan UNAIR Talent IT.
            </p>

        </div>

        {{-- PESAN VALIDASI --}}
        @if ($errors->any())
            <div class="auth-alert auth-alert-danger" role="alert">

                <strong>Periksa kembali data registrasi:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        {{-- FORM REGISTER --}}
        <form method="POST" action="{{ route('register.submit') }}" class="auth-form" id="register-form">
            @csrf

            {{-- ======================================= --}}
            {{-- INFORMASI AKUN --}}
            {{-- ======================================= --}}

            <section class="auth-form-section">

                <h3>Informasi Akun</h3>

                <div class="auth-form-grid">

                    {{-- NAMA LENGKAP --}}
                    <div class="auth-form-group">

                        <label for="name">
                            Nama Lengkap
                            <span class="required">*</span>
                        </label>

                        <input type="text" id="name" name="name"
                            class="auth-input @error('name') is-invalid @enderror" value="{{ old('name') }}"
                            maxlength="100" placeholder="Nama lengkap" autocomplete="name" required>

                    </div>

                    {{-- EMAIL --}}
                    <div class="auth-form-group">

                        <label for="email">
                            Email
                            <span class="required">*</span>
                        </label>

                        <input type="email" id="email" name="email"
                            class="auth-input @error('email') is-invalid @enderror" value="{{ old('email') }}"
                            maxlength="255" placeholder="nama@email.com" autocomplete="email" required>

                    </div>

                    {{-- PASSWORD --}}
                    <div class="auth-form-group">

                        <label for="password">
                            Password
                            <span class="required">*</span>
                        </label>

                        <div class="auth-password-container">

                            <input type="password" id="password" name="password"
                                class="auth-input @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter"
                                autocomplete="new-password" minlength="8" required>

                            <button type="button" class="auth-password-button" data-toggle-password="password"
                                aria-label="Tampilkan password" aria-pressed="false">
                                Tampilkan
                            </button>

                        </div>

                    </div>

                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="auth-form-group">

                        <label for="password_confirmation">
                            Konfirmasi Password
                            <span class="required">*</span>
                        </label>

                        <div class="auth-password-container">

                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="auth-input" placeholder="Ulangi password" autocomplete="new-password" minlength="8"
                                required>

                            <button type="button" class="auth-password-button" data-toggle-password="password_confirmation"
                                aria-label="Tampilkan konfirmasi password" aria-pressed="false">
                                Tampilkan
                            </button>

                        </div>

                    </div>

                </div>

            </section>

            {{-- ======================================= --}}
            {{-- JENIS AKUN --}}
            {{-- ======================================= --}}

            <section class="auth-form-section">

                <h3>Jenis Akun</h3>

                <div class="auth-form-group">

                    <label for="role">
                        Daftar Sebagai
                        <span class="required">*</span>
                    </label>

                    <select name="role" id="role" class="auth-input auth-select @error('role') is-invalid @enderror"
                        required>

                        <option value="Student" @selected(old('role', 'Student') === 'Student')>
                            Mahasiswa (Student)
                        </option>

                        <option value="HR" @selected(old('role') === 'HR')>
                            HR Perusahaan
                        </option>

                    </select>

                </div>

            </section>

            {{-- ======================================= --}}
            {{-- DATA STUDENT --}}
            {{-- ======================================= --}}

           <section id="student-fields" class="auth-form-section">

    <h3>Data Mahasiswa</h3>

    <div class="auth-form-group">
        <label for="angkatan">
            Tahun Angkatan
            <span class="required">*</span>
        </label>

        <input type="number" id="angkatan" name="angkatan"
            class="auth-input @error('angkatan') is-invalid @enderror"
            value="{{ old('angkatan') }}"
            min="2000" max="{{ date('Y') }}" placeholder="Contoh: 2024">
    </div>

    <div class="auth-form-group">
        <label for="bio">Bio</label>

        <textarea id="bio" name="bio" rows="3" maxlength="500"
            class="auth-input auth-textarea @error('bio') is-invalid @enderror"
            placeholder="Contoh: Mahasiswa IT yang tertarik pada pengembangan web.">{{ old('bio') }}</textarea>
    </div>

    <div class="auth-form-group">
        <label for="is_available">
            Open to Opportunities?
            <span class="required">*</span>
        </label>

        <select id="is_available" name="is_available"
            class="auth-input auth-select @error('is_available') is-invalid @enderror">
            <option value="1" @selected(old('is_available') === '1')>
                Ya, saya terbuka untuk peluang magang/kerja
            </option>
            <option value="0" @selected(old('is_available', '0') === '0')>
                Belum, saya sedang tidak mencari
            </option>
        </select>
    </div>

</section>

            {{-- ======================================= --}}
            {{-- DATA HR --}}
            {{-- ======================================= --}}

            <section id="hr-fields" class="auth-form-section" hidden>

                <h3>Data Perusahaan</h3>

                {{-- STATUS PERUSAHAAN --}}
                <div class="auth-form-group">

                    <label for="company_mode">
                        Status Perusahaan
                        <span class="required">*</span>
                    </label>

                    <select name="company_mode" id="company_mode"
                        class="auth-input auth-select @error('company_mode') is-invalid @enderror">

                        <option value="existing" @selected(old('company_mode', 'existing') === 'existing')>
                            Perusahaan Sudah Terdaftar
                        </option>

                        <option value="new" @selected(old('company_mode') === 'new')>
                            Perusahaan Belum Terdaftar
                        </option>

                    </select>

                </div>

                {{-- =================================== --}}
                {{-- PERUSAHAAN SUDAH TERDAFTAR --}}
                {{-- =================================== --}}

                <div id="existing-company-fields">

                    <div class="auth-form-group">

                        <label for="company_id">
                            Pilih Perusahaan
                            <span class="required">*</span>
                        </label>

                        <select name="company_id" id="company_id"
                            class="auth-input auth-select @error('company_id') is-invalid @enderror">

                            <option value="">
                                -- Pilih Perusahaan --
                            </option>

                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>
                                    {{ $company->nama_perusahaan }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>

                {{-- =================================== --}}
                {{-- PERUSAHAAN BELUM TERDAFTAR --}}
                {{-- =================================== --}}

                <div id="new-company-fields" hidden>

                    <div class="auth-form-grid">

                        {{-- NAMA PERUSAHAAN --}}
                        <div class="auth-form-group">

                            <label for="company_name">
                                Nama Perusahaan
                                <span class="required">*</span>
                            </label>

                            <input type="text" id="company_name" name="company_name"
                                class="auth-input @error('company_name') is-invalid @enderror"
                                value="{{ old('company_name') }}" maxlength="150" placeholder="Nama perusahaan">

                        </div>

                        {{-- INDUSTRI --}}
                        <div class="auth-form-group">

                            <label for="company_industry">
                                Industri
                                <span class="required">*</span>
                            </label>

                            <input type="text" id="company_industry" name="company_industry"
                                class="auth-input @error('company_industry') is-invalid @enderror"
                                value="{{ old('company_industry') }}" maxlength="100"
                                placeholder="Contoh: Teknologi Informasi">

                        </div>

                        {{-- KOTA --}}
                        <div class="auth-form-group">

                            <label for="company_city">
                                Kota
                            </label>

                            <input type="text" id="company_city" name="company_city"
                                class="auth-input @error('company_city') is-invalid @enderror"
                                value="{{ old('company_city') }}" maxlength="100" placeholder="Contoh: Surabaya">

                        </div>

                        {{-- WEBSITE --}}
                        <div class="auth-form-group">

                            <label for="company_website">
                                Website
                            </label>

                            <input type="url" id="company_website" name="company_website"
                                class="auth-input @error('company_website') is-invalid @enderror"
                                value="{{ old('company_website') }}" maxlength="255"
                                placeholder="https://perusahaan.com">

                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="auth-form-group auth-full-width">

                            <label for="company_description">
                                Deskripsi Perusahaan
                            </label>

                            <textarea id="company_description" name="company_description"
                                class="auth-input auth-textarea @error('company_description') is-invalid @enderror" rows="3"
                                placeholder="Deskripsi singkat perusahaan">{{ old('company_description') }}</textarea>

                        </div>

                        {{-- ALAMAT --}}
                        <div class="auth-form-group auth-full-width">

                            <label for="company_address">
                                Alamat Perusahaan
                            </label>

                            <textarea id="company_address" name="company_address"
                                class="auth-input auth-textarea @error('company_address') is-invalid @enderror" rows="2"
                                placeholder="Alamat kantor perusahaan">{{ old('company_address') }}</textarea>

                        </div>

                    </div>

                    <div class="auth-info">
                        Perusahaan baru akan diverifikasi oleh Admin
                        sebelum akun HR diaktifkan.
                    </div>

                </div>

                <p class="auth-hint">
                    Akun HR dapat digunakan setelah mendapat
                    persetujuan Admin.
                </p>

            </section>

            {{-- TOMBOL DAFTAR --}}
            <button type="submit" class="auth-button">
                Buat Akun
            </button>

        </form>

        {{-- LINK LOGIN --}}
        <div class="auth-bottom-link">

            Sudah memiliki akun?

            <a href="{{ route('login') }}">
                Login
            </a>

        </div>

    </div>

@endsection

{{-- ======================================= --}}
{{-- SCRIPT FORM DINAMIS STUDENT / HR --}}
{{-- ======================================= --}}

@push('scripts')
    <script>
        (function() {

            const role = document.getElementById('role');
            const companyMode = document.getElementById('company_mode');

            const studentFields = document.getElementById('student-fields');
            const hrFields = document.getElementById('hr-fields');

            const existingFields = document.getElementById('existing-company-fields');
            const newFields = document.getElementById('new-company-fields');

            function toggleFields(element, active) {

                element.hidden = !active;

                element.querySelectorAll('input, select, textarea')
                    .forEach(function(input) {
                        input.disabled = !active;
                    });

            }

            function updateFields() {

                const isHr = role.value === 'HR';
                const isNew = companyMode.value === 'new';

                // Tampilkan field sesuai role
                toggleFields(studentFields, !isHr);
                toggleFields(hrFields, isHr);

                // Tampilkan pilihan perusahaan sesuai mode
                toggleFields(existingFields, isHr && !isNew);
                toggleFields(newFields, isHr && isNew);

                // Validasi field yang sedang aktif
                document.getElementById('angkatan').required = !isHr;

                companyMode.required = isHr;

                document.getElementById('company_id').required =
                    isHr && !isNew;

                document.getElementById('company_name').required =
                    isHr && isNew;

                document.getElementById('company_industry').required =
                    isHr && isNew;

            }

            role.addEventListener('change', updateFields);

            companyMode.addEventListener('change', updateFields);

            updateFields();

        })();
    </script>
@endpush
