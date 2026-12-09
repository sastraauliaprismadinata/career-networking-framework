<?php

use App\Http\Controllers\Admin\ExperienceCategoryController;
use App\Http\Controllers\Admin\HrApprovalController;
use App\Http\Controllers\Admin\SkillSuggestionReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InterviewScheduleController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Student\PortfolioController;
use App\Http\Controllers\SelectionResultController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\Student\SkillSuggestionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Hr\CandidateController;
use App\Http\Controllers\Hr\ShortlistController;
use App\Http\Controllers\Hr\InvitationController;


Route::get('/', function () {
    return view('welcome');
});

/* Route LaporanController — Akses: admin, hr SAJA */
Route::middleware(['auth', 'account.active'])->group(function () {
    Route::get('/reports', [LaporanController::class, 'index'])->name('laporan.index');
});

Route::get('/tes-layout', function () {
    return view('tes-layout');
});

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

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Halaman sementara untuk menguji login
    Route::get('/auth-home', function () {
        return view('auth.home');
    })
        ->middleware(['auth', 'account.active'])
        ->name('auth.home');
});

Route::middleware(['auth', 'account.active', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // T1 Persetujuan Akun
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

        // M1 Keahlian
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

        // Daftar usulan Pending
        Route::get('/skill-suggestions', [SkillSuggestionReviewController::class, 'index'])
            ->name('skill-suggestions.index');
        Route::post('/skill-suggestions/{id}/approve', [SkillSuggestionReviewController::class, 'approve'])
            ->whereNumber('id')
            ->name('skill-suggestions.approve');
        Route::post('/skill-suggestions/{id}/reject', [SkillSuggestionReviewController::class, 'reject'])
            ->whereNumber('id')
            ->name('skill-suggestions.reject');

        // M3 Master Perusahaan (CRUD khusus Admin)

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


// M1 - Usulan Skill oleh Student
Route::middleware(['auth', 'account.active', 'role:Student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/skill-suggestions', [SkillSuggestionController::class, 'index'])
            ->name('skill-suggestions.index');
        Route::post('/skill-suggestions', [SkillSuggestionController::class, 'store'])
            ->name('skill-suggestions.store');
    });

// M1 - Daftar Master Keahlian (Guest, Student, HR, dan Admin)
Route::get('/skills', [SkillController::class, 'index'])
    ->name('skills.index');

// Transaksi 4 & 5 - Route khusus Student
Route::middleware(['auth', 'account.active', 'role:Student'])->group(function () {
    // T4: Undangan Wawancara & Reschedule Maksimal 2x
    Route::get('/student/invitations', [InterviewScheduleController::class, 'studentInvitations'])
        ->name('student.invitations');
    Route::post('/invitations/{id}/respond', [InterviewScheduleController::class, 'respondInvitation'])
        ->whereNumber('id')
        ->name('invitations.respond');
    Route::post('/invitations/{id}/reschedule', [InterviewScheduleController::class, 'requestReschedule'])
        ->whereNumber('id')
        ->name('invitations.reschedule');

    // T5: Hasil Seleksi & Pemilihan Satu Tawaran Magang
    Route::get('/student/selections', [SelectionResultController::class, 'studentIndex'])
        ->name('student.selections');
    Route::post('/student/selections/{id}/accept', [SelectionResultController::class, 'acceptOffer'])
        ->whereNumber('id')
        ->name('student.selections.accept');
});

// Transaksi 4 & 5 - Route khusus HR
Route::middleware(['auth', 'account.active', 'role:HR'])->group(function () {
    // T4: Peninjauan Reschedule Wawancara
    Route::get('/hr/reschedules', [InterviewScheduleController::class, 'hrReschedules'])
        ->name('hr.reschedules');
    Route::post('/reschedules/{rescheduleId}/review', [InterviewScheduleController::class, 'reviewReschedule'])
        ->whereNumber('rescheduleId')
        ->name('reschedules.review');

    // T5: Pencatatan Hasil Akhir Seleksi
    Route::get('/hr/selections', [SelectionResultController::class, 'hrIndex'])
        ->name('hr.selections');
    Route::post('/hr/selections/{id}/decide', [SelectionResultController::class, 'storeDecision'])
        ->whereNumber('id')
        ->name('hr.selections.decide');
});

// Kategori Pengalaman (Admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori-pengalaman', ExperienceCategoryController::class)
        ->except(['show'])
        ->parameters(['kategori-pengalaman' => 'kategori_pengalaman']);
});

// Portofolio (Mahasiswa)
Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::resource('portofolio', PortfolioController::class)
        ->except(['show']);
});
// T3 - Pengajuan Undangan Wawancara (khusus HR)
Route::middleware(['auth', 'account.active', 'role:HR'])
    ->prefix('hr')
    ->name('hr.')
    ->group(function () {
        // Pencarian kandidat dan detail profil
        Route::get('/candidates', [CandidateController::class, 'index'])
            ->name('candidates.index');
        Route::get('/candidates/{id}', [CandidateController::class, 'show'])
            ->whereNumber('id')
            ->name('candidates.show');

        // Shortlist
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
        Route::delete('/shortlists/{id}/candidates/{studentId}', [ShortlistController::class, 'removeCandidate'])
            ->whereNumber(['id', 'studentId'])
            ->name('shortlists.candidates.remove');

        // Undangan wawancara
        Route::get('/invitations', [InvitationController::class, 'index'])
            ->name('invitations.index');
        Route::get('/invitations/create', [InvitationController::class, 'create'])
            ->name('invitations.create');
        Route::post('/invitations', [InvitationController::class, 'store'])
            ->name('invitations.store');
    });
