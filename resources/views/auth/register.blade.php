<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Talent Scouting</title>
</head>

<body>

    <h1>Registrasi Akun</h1>
    <p>Daftar sebagai mahasiswa atau HR perusahaan.</p>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <div>
            <label>Daftar Sebagai</label>
            <select name="role" id="role">
                <option value="Student" @selected(old('role', 'Student') === 'Student')>
                    Student
                </option>
                <option value="HR" @selected(old('role') === 'HR')>
                    HR
                </option>
            </select>
        </div>

        <!-- DATA STUDENT -->
        <div id="student-fields">
            <label>Tahun Angkatan</label>
            <input type="number" name="angkatan" id="angkatan" value="{{ old('angkatan') }}" min="2000"
                max="{{ date('Y') }}">
        </div>

        <!-- DATA HR -->
        <div id="hr-fields" hidden>
            <div>
                <label>Status Perusahaan</label>
                <select name="company_mode" id="company_mode">
                    <option value="existing" @selected(old('company_mode', 'existing') === 'existing')>
                        Perusahaan Sudah Terdaftar
                    </option>
                    <option value="new" @selected(old('company_mode') === 'new')>
                        Perusahaan Belum Terdaftar
                    </option>
                </select>
            </div>

            <!-- PERUSAHAAN LAMA -->
            <div id="existing-company-fields">
                <label>Pilih Perusahaan</label>
                <select name="company_id" id="company_id">
                    <option value="">-- Pilih Perusahaan --</option>

                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>
                            {{ $company->nama_perusahaan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- PERUSAHAAN BARU -->
            <div id="new-company-fields" hidden>
                <div>
                    <label>Nama Perusahaan</label>
                    <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}">
                </div>

                <div>
                    <label>Industri</label>
                    <input type="text" name="company_industry" id="company_industry"
                        value="{{ old('company_industry') }}">
                </div>

                <div>
                    <label>Kota</label>
                    <input type="text" name="company_city" value="{{ old('company_city') }}">
                </div>

                <div>
                    <label>Deskripsi Perusahaan</label>
                    <textarea name="company_description">{{ old('company_description') }}</textarea>
                </div>

                <div>
                    <label>Website</label>
                    <input type="url" name="company_website" value="{{ old('company_website') }}">
                </div>

                <div>
                    <label>Alamat</label>
                    <textarea name="company_address">{{ old('company_address') }}</textarea>
                </div>

                <p>Perusahaan baru akan diverifikasi oleh Admin.</p>
            </div>
        </div>

        <div>
            <button type="submit">Daftar</button>
        </div>
    </form>

    <p>
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Login</a>
    </p>

    <script>
        const role = document.getElementById('role');
        const companyMode = document.getElementById('company_mode');

        const studentFields = document.getElementById('student-fields');
        const hrFields = document.getElementById('hr-fields');
        const existingFields = document.getElementById('existing-company-fields');
        const newFields = document.getElementById('new-company-fields');

        function toggleFields(element, active) {
            element.hidden = !active;

            element.querySelectorAll('input, select, textarea')
                .forEach(input => {
                    input.disabled = !active;
                });
        }

        function updateFields() {
            const isHr = role.value === 'HR';
            const isNew = companyMode.value === 'new';

            toggleFields(studentFields, !isHr);
            toggleFields(hrFields, isHr);
            toggleFields(existingFields, isHr && !isNew);
            toggleFields(newFields, isHr && isNew);

            document.getElementById('angkatan').required = !isHr;
            document.getElementById('company_id').required = isHr && !isNew;
            document.getElementById('company_name').required = isHr && isNew;
            document.getElementById('company_industry').required = isHr && isNew;
        }

        role.addEventListener('change', updateFields);
        companyMode.addEventListener('change', updateFields);

        updateFields();
    </script>
</body>

</html>
