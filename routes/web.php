<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\YayasanController;
use App\Http\Controllers\SuperAdmin\SekolahController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\KpiController;
use App\Http\Controllers\SuperAdmin\LaporanController;
use App\Http\Controllers\AdminSekolah\DashboardController as AdminSekolahDashboardController;
use App\Http\Controllers\AdminSekolah\GuruController;
use App\Http\Controllers\Atasan\DashboardController as AtasanDashboardController;

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Role-specific dashboard routes (placeholders)
Route::middleware('auth')->group(function () {
    // Super Admin routes
    Route::middleware('role:super_admin')->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('yayasan', YayasanController::class)->except(['show']);
        Route::resource('sekolah', SekolahController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('kpi', [KpiController::class, 'index'])->name('kpi.index');
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
        Route::post('laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.export-excel');
    });

    // Admin Sekolah routes
    Route::middleware('role:admin_sekolah')->prefix('admin-sekolah')->name('admin-sekolah.')->group(function () {
        Route::get('/dashboard', [AdminSekolahDashboardController::class, 'index'])->name('dashboard');
        Route::resource('guru', GuruController::class)->except(['show']);
        Route::get('guru/import/form', [GuruController::class, 'showImportForm'])->name('guru.import.form');
        Route::get('guru/import/template', [GuruController::class, 'downloadTemplate'])->name('guru.import.template');
        Route::post('guru/import', [GuruController::class, 'import'])->name('guru.import');

        Route::resource('users', \App\Http\Controllers\AdminSekolah\UserController::class)->except(['show']);
        Route::resource('kpi', \App\Http\Controllers\AdminSekolah\KpiController::class)->except(['show']);
        Route::get('kpi/import/form', [\App\Http\Controllers\AdminSekolah\KpiController::class, 'showImportForm'])->name('kpi.import.form');
        Route::get('kpi/import/template', [\App\Http\Controllers\AdminSekolah\KpiController::class, 'downloadTemplate'])->name('kpi.import.template');
        Route::post('kpi/import', [\App\Http\Controllers\AdminSekolah\KpiController::class, 'import'])->name('kpi.import');
        Route::resource('periode', \App\Http\Controllers\AdminSekolah\PeriodeController::class)->except(['show']);
        Route::post('periode/{periode}/activate', [\App\Http\Controllers\AdminSekolah\PeriodeController::class, 'activate'])->name('periode.activate');
        Route::post('periode/{periode}/deactivate', [\App\Http\Controllers\AdminSekolah\PeriodeController::class, 'deactivate'])->name('periode.deactivate');

        // Peer Assignment
        Route::get('peer-assignment', [\App\Http\Controllers\AdminSekolah\PeerAssignmentController::class, 'index'])->name('peer-assignment.index');
        Route::post('peer-assignment', [\App\Http\Controllers\AdminSekolah\PeerAssignmentController::class, 'store'])->name('peer-assignment.store');
        Route::post('peer-assignment/auto-assign', [\App\Http\Controllers\AdminSekolah\PeerAssignmentController::class, 'autoAssign'])->name('peer-assignment.auto-assign');

        // Monitoring
        Route::get('monitoring', [\App\Http\Controllers\AdminSekolah\MonitoringController::class, 'index'])->name('monitoring.index');
        Route::post('monitoring/send-reminder', [\App\Http\Controllers\AdminSekolah\MonitoringController::class, 'sendReminder'])->name('monitoring.send-reminder');
        Route::get('monitoring/export-excel', [\App\Http\Controllers\AdminSekolah\MonitoringController::class, 'exportExcel'])->name('monitoring.export-excel');

        // Laporan
        Route::get('laporan', [\App\Http\Controllers\AdminSekolah\LaporanController::class, 'index'])->name('laporan.index');
        Route::post('laporan/export-pdf', [\App\Http\Controllers\AdminSekolah\LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
        Route::post('laporan/export-excel', [\App\Http\Controllers\AdminSekolah\LaporanController::class, 'exportExcel'])->name('laporan.export-excel');

        // Activity Log
        Route::get('activity-log', [\App\Http\Controllers\AdminSekolah\ActivityLogController::class, 'index'])->name('activity-log.index');
    });

    Route::middleware('role:atasan')->prefix('atasan')->name('atasan.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Atasan\DashboardController::class, 'index'])->name('dashboard');

        // Penilaian Guru
        Route::get('/penilaian', [\App\Http\Controllers\Atasan\PenilaianController::class, 'index'])->name('penilaian.index');
        Route::get('/penilaian/create/{guru}', [\App\Http\Controllers\Atasan\PenilaianController::class, 'create'])->name('penilaian.create');
        Route::post('/penilaian/store/{guru}', [\App\Http\Controllers\Atasan\PenilaianController::class, 'store'])->name('penilaian.store');
        Route::get('/penilaian/{penilaian}', [\App\Http\Controllers\Atasan\PenilaianController::class, 'show'])->name('penilaian.show');

        // Approval Penilaian
        Route::get('/approval', [\App\Http\Controllers\Atasan\ApprovalController::class, 'index'])->name('approval.index');
        Route::post('/approval/approve/{guru}', [\App\Http\Controllers\Atasan\ApprovalController::class, 'approve'])->name('approval.approve');
        Route::post('/approval/reject/{guru}', [\App\Http\Controllers\Atasan\ApprovalController::class, 'reject'])->name('approval.reject');
        Route::post('/approval/bulk-approve', [\App\Http\Controllers\Atasan\ApprovalController::class, 'bulkApprove'])->name('approval.bulk-approve');

        // Laporan
        Route::get('/laporan', [\App\Http\Controllers\Atasan\LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan/export-pdf', [\App\Http\Controllers\Atasan\LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
        Route::post('/laporan/export-excel', [\App\Http\Controllers\Atasan\LaporanController::class, 'exportExcel'])->name('laporan.export-excel');
    });

    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Guru\DashboardController::class, 'index'])->name('dashboard');

        // Penilaian Diri
        Route::get('/penilaian-diri', [\App\Http\Controllers\Guru\PenilaianDiriController::class, 'index'])->name('penilaian-diri.index');
        Route::post('/penilaian-diri', [\App\Http\Controllers\Guru\PenilaianDiriController::class, 'store'])->name('penilaian-diri.store');

        // Penilaian Sejawat
        Route::get('/penilaian-sejawat', [\App\Http\Controllers\Guru\PenilaianSejawaController::class, 'index'])->name('penilaian-sejawat.index');
        Route::get('/penilaian-sejawat/create/{peer}', [\App\Http\Controllers\Guru\PenilaianSejawaController::class, 'create'])->name('penilaian-sejawat.create');
        Route::post('/penilaian-sejawat/store/{peer}', [\App\Http\Controllers\Guru\PenilaianSejawaController::class, 'store'])->name('penilaian-sejawat.store');
        Route::get('/penilaian-sejawat/{penilaian}', [\App\Http\Controllers\Guru\PenilaianSejawaController::class, 'show'])->name('penilaian-sejawat.show');

        // Hasil Penilaian
        Route::get('/hasil-penilaian', [\App\Http\Controllers\Guru\HasilPenilaianController::class, 'index'])->name('hasil-penilaian.index');
        Route::get('/hasil-penilaian/export-pdf', [\App\Http\Controllers\Guru\HasilPenilaianController::class, 'exportPdf'])->name('hasil-penilaian.export-pdf');
    });

    // Shared Profile Routes (all authenticated users)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Root redirect to role-specific dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});






















