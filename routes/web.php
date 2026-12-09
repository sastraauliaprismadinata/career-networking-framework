<?php

use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExperienceCategoryController;
use App\Http\Controllers\Admin\HrApprovalController;
use App\Http\Controllers\Admin\SkillSuggestionReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Hr\CandidateController;
use App\Http\Controllers\Hr\DashboardController as HrDashboardController;
use App\Http\Controllers\Hr\InvitationController;
use App\Http\Controllers\Hr\ShortlistController;
use App\Http\Controllers\InterviewScheduleController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SelectionResultController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\PortfolioController;
use App\Http\Controllers\Student\SkillSuggestionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIK (bisa dibuka siapa saja, login atau belum)
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('home');

// Guest menuju Landing Page.
// Pengguna login menuju dashboard sesuai role.
Route::get('/dashboard', function (Request $request) {
    return $request->user()
        ? redirect()->route('auth.home')
        : redirect()->route('home');
})->name('dashboard');

// M1 - Daftar Master Keahlian
// Dapat diakses Guest, Student, HR, dan Admin
Route::get('/skills', [SkillController::class, 'index'])
    ->name('skills.index');

// Halaman uji layout hanya di environment lokal
if (app()->environment('local')) {
    Route::get('/tes-layout', function () {
        return view('tes-layout');
    });
}

/*
|| GUEST-ONLY (hanya yang belum login)
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

/*
|--------------------------------------------------------------------------
| SUDAH LOGIN (SEMUA ROLE)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Arahkan pengguna ke dashboard berdasarkan role
    Route::get('/auth-home', function (Request $request) {

        $role = strtolower(
            $request->user()?->role?->nama_role ?? ''
        );

        $target = [
            'admin'   => 'admin.dashboard',
            'hr'      => 'hr.dashboard',
            'student' => 'student.dashboard',
        ][$role] ?? null;

        abort_unless($target, 403);

        return redirect()->route($target);
    })
        ->middleware('account.active')
        ->name('auth.home');
});

/*
|--------------------------------------------------------------------------
| LAPORAN - ADMIN DAN HR
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.active',
    'role:Admin,HR'
])->group(function () {

    Route::get('/reports', [LaporanController::class, 'index'])
        ->name('laporan.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.active',
    'role:Admin'
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // =====================================
        // DASHBOARD ADMIN
        // =====================================

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // =====================================
        // T1 - PERSETUJUAN AKUN HR
        // =====================================

        Route::get('/hr-approvals', [HrApprovalController::class, 'index'])
            ->name('hr-approvals.index');

        Route::get('/hr-approvals/{id}', [HrApprovalController::class, 'show'])
            ->whereNumber('id')
            ->name('hr-approvals.show');

        Route::post('/hr-approvals/{id}/approve', [HrApprovalController::class, 'approve'])
            ->whereNumber('id')
            ->name('hr-approvals.approve');

        Route::post('/hr-approvals/{id}/reject', [HrApprovalController::class, 'reject'])
            ->whereNumber('id')
            ->name('hr-approvals.reject');


        // =====================================
        // M1 - MASTER KEAHLIAN
        // =====================================

        Route::get('/skills/create', [SkillController::class, 'create'])
            ->name('skills.create');

        Route::post('/skills', [SkillController::class, 'store'])
            ->name('skills.store');

        Route::get('/skills/{id}/edit', [SkillController::class, 'edit'])
            ->whereNumber('id')
            ->name('skills.edit');

        Route::put('/skills/{id}', [SkillController::class, 'update'])
            ->whereNumber('id')
            ->name('skills.update');

        Route::delete('/skills/{id}', [SkillController::class, 'destroy'])
            ->whereNumber('id')
            ->name('skills.destroy');


        // =====================================
        // M1 - REVIEW USULAN KEAHLIAN
        // =====================================

        Route::get('/skill-suggestions', [SkillSuggestionReviewController::class, 'index'])
            ->name('skill-suggestions.index');

        Route::post('/skill-suggestions/{id}/approve', [SkillSuggestionReviewController::class, 'approve'])
            ->whereNumber('id')
            ->name('skill-suggestions.approve');

        Route::post('/skill-suggestions/{id}/reject', [SkillSuggestionReviewController::class, 'reject'])
            ->whereNumber('id')
            ->name('skill-suggestions.reject');


        // =====================================
        // M2 - KATEGORI PENGALAMAN
        // =====================================

        Route::resource(
            'kategori-pengalaman',
            ExperienceCategoryController::class
        )
            ->except(['show'])
            ->parameters([
                'kategori-pengalaman' => 'kategori_pengalaman'
            ]);


        // =====================================
        // M3 - MASTER PERUSAHAAN
        // =====================================

        Route::get('/companies', [CompanyController::class, 'index'])
            ->name('companies.index');

        Route::get('/companies/create', [CompanyController::class, 'create'])
            ->name('companies.create');

        Route::post('/companies', [CompanyController::class, 'store'])
            ->name('companies.store');

        Route::get('/companies/{id}/edit', [CompanyController::class, 'edit'])
            ->whereNumber('id')
            ->name('companies.edit');

        Route::put('/companies/{id}', [CompanyController::class, 'update'])
            ->whereNumber('id')
            ->name('companies.update');

        Route::delete('/companies/{id}', [CompanyController::class, 'destroy'])
            ->whereNumber('id')
            ->name('companies.destroy');
    });


/*
|--------------------------------------------------------------------------
| HR
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.active',
    'role:HR'
])->group(function () {

    // T4 - Review reschedule
    // URL lama tetap dipertahankan
    Route::post(
        '/reschedules/{rescheduleId}/review',
        [InterviewScheduleController::class, 'reviewReschedule']
    )
        ->whereNumber('rescheduleId')
        ->name('reschedules.review');


    Route::prefix('hr')
        ->name('hr.')
        ->group(function () {

            // =====================================
            // DASHBOARD HR
            // =====================================

            Route::get('/dashboard', [HrDashboardController::class, 'index'])
                ->name('dashboard');


            // =====================================
            // T3 - PENCARIAN KANDIDAT
            // =====================================

            Route::get('/candidates', [CandidateController::class, 'index'])
                ->name('candidates.index');

            Route::get('/candidates/{id}', [CandidateController::class, 'show'])
                ->whereNumber('id')
                ->name('candidates.show');


            // =====================================
            // T3 - SHORTLIST
            // =====================================

            Route::get('/shortlists', [ShortlistController::class, 'index'])
                ->name('shortlists.index');

            Route::post('/shortlists', [ShortlistController::class, 'store'])
                ->name('shortlists.store');

            Route::get('/shortlists/{id}', [ShortlistController::class, 'show'])
                ->whereNumber('id')
                ->name('shortlists.show');

            Route::delete('/shortlists/{id}', [ShortlistController::class, 'destroy'])
                ->whereNumber('id')
                ->name('shortlists.destroy');

            Route::post('/shortlists/{id}/candidates', [ShortlistController::class, 'addCandidate'])
                ->whereNumber('id')
                ->name('shortlists.candidates.add');

            Route::delete(
                '/shortlists/{id}/candidates/{studentId}',
                [ShortlistController::class, 'removeCandidate']
            )
                ->whereNumber(['id', 'studentId'])
                ->name('shortlists.candidates.remove');


            // =====================================
            // T3 - UNDANGAN WAWANCARA
            // =====================================

            Route::get('/invitations', [InvitationController::class, 'index'])
                ->name('invitations.index');

            Route::get('/invitations/create', [InvitationController::class, 'create'])
                ->name('invitations.create');

            Route::post('/invitations', [InvitationController::class, 'store'])
                ->name('invitations.store');


            // =====================================
            // T4 - RESCHEDULE WAWANCARA
            // =====================================

            Route::get('/reschedules', [InterviewScheduleController::class, 'hrReschedules'])
                ->name('reschedules');


            // =====================================
            // T5 - HASIL SELEKSI
            // =====================================

            Route::get('/selections', [SelectionResultController::class, 'hrIndex'])
                ->name('selections');

            Route::post('/selections/{id}/decide', [SelectionResultController::class, 'storeDecision'])
                ->whereNumber('id')
                ->name('selections.decide');
        });
});


/*
|--------------------------------------------------------------------------
| MAHASISWA / STUDENT
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.active',
    'role:Student'
])->group(function () {

    // =====================================
    // T4 - RESPONS UNDANGAN
    // =====================================

    Route::post('/invitations/{id}/respond', [InterviewScheduleController::class, 'respondInvitation'])
        ->whereNumber('id')
        ->name('invitations.respond');

    Route::post('/invitations/{id}/reschedule', [InterviewScheduleController::class, 'requestReschedule'])
        ->whereNumber('id')
        ->name('invitations.reschedule');


    Route::prefix('student')
        ->name('student.')
        ->group(function () {

            // =====================================
            // DASHBOARD STUDENT
            // =====================================

            Route::get('/dashboard', [StudentDashboardController::class, 'index'])
                ->name('dashboard');


            // =====================================
            // M1 - USULAN KEAHLIAN
            // =====================================

            Route::get('/skill-suggestions', [SkillSuggestionController::class, 'index'])
                ->name('skill-suggestions.index');

            Route::post('/skill-suggestions', [SkillSuggestionController::class, 'store'])
                ->name('skill-suggestions.store');


            // =====================================
            // T4 - UNDANGAN WAWANCARA
            // =====================================

            Route::get('/invitations', [InterviewScheduleController::class, 'studentInvitations'])
                ->name('invitations');


            // =====================================
            // T5 - HASIL SELEKSI
            // =====================================

            Route::get('/selections', [SelectionResultController::class, 'studentIndex'])
                ->name('selections');

            Route::post('/selections/{id}/accept', [SelectionResultController::class, 'acceptOffer'])
                ->whereNumber('id')
                ->name('selections.accept');
        });


    // =====================================
    // PORTOFOLIO STUDENT
    // =====================================
    // URL dan nama route lama dipertahankan

    Route::prefix('mahasiswa')
        ->name('mahasiswa.')
        ->group(function () {

            Route::resource('portofolio', PortfolioController::class)
                ->except(['show']);
        });
});
