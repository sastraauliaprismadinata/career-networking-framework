<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Login
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi data login
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. Periksa email dan password
        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.',
                ])
                ->onlyInput('email');
        }

        // 3. Ambil data pengguna yang berhasil login
        $user = Auth::user();
        $role = $user->role?->nama_role;

        // 4. Periksa role
        if (!in_array($role, ['Admin', 'Student', 'HR'], true)) {
            return $this->rejectLogin(
                $request,
                'Role akun tidak valid.'
            );
        }

        // 5. Khusus HR, wajib disetujui Admin
        if (
            $role === 'HR' &&
            $user->status_persetujuan_hr !== 'Approved'
        ) {
            return $this->rejectLogin(
                $request,
                'Akun HR belum disetujui oleh Admin.'
            );
        }

        // 6. Semua akun wajib aktif
        if ($user->status_akun !== 'Active') {
            return $this->rejectLogin(
                $request,
                'Akun tidak aktif. Hubungi Admin.'
            );
        }

        // 7. Regenerasi session setelah login
        $request->session()->regenerate();

        return redirect()->route('auth.home');
    }

    private function rejectLogin(Request $request, string $message)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()
            ->withErrors(['email' => $message])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil logout.');
    }

    // Register
    public function showRegister()
    {
        // Hanya tampilkan perusahaan aktif.
        $companies = DB::table('companies')
            ->where('status_perusahaan', 'Active')
            ->orderBy('nama_perusahaan')
            ->get(['id', 'nama_perusahaan']);

        return view('auth.register', compact('companies'));
    }

    public function register(Request $request)
    {
        // 1. Aturan validasi umum
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => [
                'required',
                Rule::in(['Student', 'HR']),
            ],
        ];

        // 2. Validasi tambahan untuk Student
       // 2. Validasi tambahan untuk Student
if ($request->input('role') === 'Student') {
    $rules['angkatan'] = [
        'required',
        'integer',
        'min:2000',
        'max:' . date('Y'),
    ];

    $rules['bio'] = ['nullable', 'string', 'max:500'];

    $rules['is_available'] = ['required', 'boolean'];
}

        // 3. Validasi tambahan untuk HR
        if ($request->input('role') === 'HR') {
            $rules['company_mode'] = [
                'required',
                Rule::in(['existing', 'new']),
            ];

            // HR memilih perusahaan yang sudah terdaftar
            if ($request->input('company_mode') === 'existing') {
                $rules['company_id'] = [
                    'required',
                    'integer',
                    Rule::exists('companies', 'id')
                        ->where('status_perusahaan', 'Active'),
                ];
            }

            // HR mendaftarkan perusahaan baru
            if ($request->input('company_mode') === 'new') {
                $rules['company_name'] = [
                    'required',
                    'string',
                    'max:150',
                ];

                $rules['company_industry'] = [
                    'required',
                    'string',
                    'max:100',
                ];

                $rules['company_city'] = [
                    'nullable',
                    'string',
                    'max:100',
                ];

                $rules['company_description'] = [
                    'nullable',
                    'string',
                ];

                $rules['company_website'] = [
                    'nullable',
                    'url',
                    'max:255',
                ];

                $rules['company_address'] = [
                    'nullable',
                    'string',
                ];
            }
        }

        $data = $request->validate($rules);

        // 4. Ambil role dari database
        $role = Role::where('nama_role', $data['role'])
            ->firstOrFail();

        // 5. Proses penyimpanan dengan transaction
        DB::transaction(function () use ($data, $role) {

            $isHr = $data['role'] === 'HR';
            $companyId = null;

            if ($isHr) {

                // A. Perusahaan sudah tersedia
                if ($data['company_mode'] === 'existing') {

                    $company = DB::table('companies')
                        ->where('id', $data['company_id'])
                        ->where('status_perusahaan', 'Active')
                        ->first();

                    if (!$company) {
                        throw ValidationException::withMessages([
                            'company_id' =>
                            'Perusahaan tidak tersedia atau tidak aktif.',
                        ]);
                    }

                    $companyId = $company->id;
                } else {

                    // B. Perusahaan baru
                    // Rapikan spasi pada nama perusahaan.
                    $companyName = trim(
                        preg_replace(
                            '/\s+/u',
                            ' ',
                            $data['company_name']
                        )
                    );

                    // Cari perusahaan dengan nama setara,
                    // tanpa membedakan kapital dan spasi.
                    $existingCompany = DB::table('companies')
                        ->whereRaw(
                            "LOWER(REGEXP_REPLACE(
                                BTRIM(nama_perusahaan),
                                '[[:space:]]+',
                                ' ',
                                'g'
                            )) = ?",
                            [mb_strtolower($companyName)]
                        )
                        ->first();

                    // Jangan membuat perusahaan duplikat.
                    if ($existingCompany) {

                        $message = $existingCompany->status_perusahaan
                            === 'Active'
                            ? 'Perusahaan sudah terdaftar. Pilih dari daftar perusahaan.'
                            : 'Perusahaan sudah tercatat dan belum aktif. Hubungi Admin untuk verifikasi.';

                        throw ValidationException::withMessages([
                            'company_name' => $message,
                        ]);
                    }

                    // Simpan perusahaan baru sebagai Inactive.
                    $companyId = DB::table('companies')
                        ->insertGetId([
                            'nama_perusahaan' => $companyName,
                            'lokasi_kota' => $data['company_city'] ?? null,
                            'deskripsi' => $data['company_description'] ?? null,
                            'industri' => $data['company_industry'],
                            'website' => $data['company_website'] ?? null,
                            'alamat' => $data['company_address'] ?? null,
                            'logo' => null,
                            'status_perusahaan' => 'Inactive',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                }
            }

            // 6. Simpan akun pengguna
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role_id' => $role->id,
                'status_akun' => $isHr ? 'Inactive' : 'Active',
                'status_persetujuan_hr' => $isHr ? 'Pending' : null,
            ]);

            // 7. Simpan profil berdasarkan role
            if ($isHr) {

                DB::table('hr_profiles')->insert([
                    'user_id' => $user->id,
                    'company_id' => $companyId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {

               DB::table('student_profiles')->insert([
    'user_id' => $user->id,
    'angkatan' => $data['angkatan'],
    'bio' => $data['bio'] ?? null,
    'is_available' => (bool) $data['is_available'],
    'created_at' => now(),
    'updated_at' => now(),
]);
            }
        });

        // 8. Pesan setelah registrasi berhasil
        $message = $data['role'] === 'HR'
            ? 'Registrasi berhasil. Akun HR dan perusahaan baru (jika ada) menunggu verifikasi Admin.'
            : 'Registrasi berhasil. Silakan login.';

        return redirect()
            ->route('login')
            ->with('success', $message);
    }
}
