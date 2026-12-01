<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MiniVideoController;
use App\Http\Controllers\MiniJobiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MiniJobiApplicationController;
use App\Http\Controllers\Api\HighlightStatisticController;
use App\Http\Controllers\Api\InformationController;
use App\Http\Controllers\WalkinGalleryController;
use App\Http\Controllers\CareerBoostdayController;
use App\Http\Controllers\CommunityForumController;
use App\Http\Controllers\FormHasilKonselingController;
use App\Http\Controllers\LaporLokerController;
use App\Http\Controllers\ProgramKemitraanCertificateController;
use App\Http\Controllers\CompanyEvaluationSurveyController;
use App\Http\Controllers\KlinikPemberiKerjaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mitra-kerja', [App\Http\Controllers\MitraKerjaController::class, 'index'])->name('mitra_kerja.index');


Route::get('/news/{id}', [App\Http\Controllers\NewsController::class, 'show'])->name('news.DetailBerita');

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/informasi', [App\Http\Controllers\InformasiController::class, 'index'])->name('informasi.index');

Route::get('/news', [App\Http\Controllers\NewsController::class, 'index'])->name('news.index');

Route::get('/about', [App\Http\Controllers\AboutController::class, 'index'])->name('about');

Route::get('/dashboard-trend', [App\Http\Controllers\DashboardTrendController::class, 'index'])->name('dashboard.trend');

Route::get('/dashboard-distribution', [App\Http\Controllers\DashboardDistributionController::class, 'index'])->name('dashboard.distribution');
Route::post('/dashboard-distribution/forecasting/verify-passcode', [App\Http\Controllers\DashboardDistributionController::class, 'verifyForecastingPasscode'])
    ->middleware('throttle:10,1')
    ->name('dashboard.distribution.forecasting.verify-passcode');
Route::get('/dashboard-distribution/forecasting', [App\Http\Controllers\DashboardDistributionController::class, 'forecasting'])
    ->name('dashboard.distribution.forecasting');

Route::get('/dashboard-performance', [App\Http\Controllers\DashboardPerformanceController::class, 'index'])->name('dashboard.performance');

Route::get('/dashboard-labor-demand', [App\Http\Controllers\DashboardLaborDemandController::class, 'index'])->name('dashboard.labor_demand');

Route::get('/informasi/{id}', [App\Http\Controllers\InformasiController::class, 'show'])->name('informasi.show');

Route::get('/virtual-karir', [App\Http\Controllers\VirtualKarirController::class, 'index'])->name('virtual-karir.index');

Route::get('/cv-review', function () {
    return view('cv-reviewer');
})->name('cv.reviewer');

// Career Boost Day (public)
Route::get('/career-boostday', [CareerBoostdayController::class, 'index'])->name('career-boostday.index');
Route::post('/career-boostday/konsultasi', [CareerBoostdayController::class, 'store'])->name('career-boostday.store');
Route::post('/career-boostday/konfirmasi-kehadiran', [CareerBoostdayController::class, 'confirmAttendance'])->name('career-boostday.confirm-attendance');

// Klinik Pemberi Kerja (public)
Route::get('/klinik-pemberi-kerja', [KlinikPemberiKerjaController::class, 'index'])
    ->name('klinik-pemberi-kerja.index');
Route::post('/klinik-pemberi-kerja', [KlinikPemberiKerjaController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('klinik-pemberi-kerja.store');

// Form Hasil Konseling (public) - not linked in navbar
Route::get('/form-hasil-konseling', [FormHasilKonselingController::class, 'index'])->name('form-hasil-konseling.index');
Route::post('/form-hasil-konseling', [FormHasilKonselingController::class, 'store'])->name('form-hasil-konseling.store');
Route::get('/form-hasil-konseling/prefill', [FormHasilKonselingController::class, 'prefill'])->name('form-hasil-konseling.prefill');

Route::get('/informasi-pasar-kerja', [App\Http\Controllers\InformasiPasarKerjaController::class, 'index'])->name('informasi_pasar_kerja.index');

// Kemitraan routes (only create and store)
Route::get('kemitraan/under_construction', function() {
    return view('kemitraan.under_construction');
})->name('kemitraan.underconstruction');

// Program Kemitraan (public)
Route::get('/program-kemitraan', [App\Http\Controllers\ProgramKemitraanController::class, 'create'])
    ->name('program-kemitraan.create');
Route::post('/program-kemitraan', [App\Http\Controllers\ProgramKemitraanController::class, 'store'])
    ->name('program-kemitraan.store');
Route::post('/program-kemitraan/evaluasi', [App\Http\Controllers\ProgramKemitraanController::class, 'storeEvaluasi'])
    ->name('program-kemitraan.evaluasi.store');
Route::post('/program-kemitraan/sertifikat/redeem', [ProgramKemitraanCertificateController::class, 'redeem'])
    ->middleware('throttle:20,1')
    ->name('program-kemitraan.sertifikat.redeem');
Route::get('/program-kemitraan/sertifikat/download/{code}', [ProgramKemitraanCertificateController::class, 'download'])
    ->name('program-kemitraan.sertifikat.download');


Route::get('kemitraan/create', [App\Http\Controllers\KemitraanController::class, 'create'])->name('kemitraan.create');
Route::post('kemitraan', [App\Http\Controllers\KemitraanController::class, 'store'])->name('kemitraan.store');
Route::post('kemitraan/survey', [App\Http\Controllers\KemitraanController::class, 'storeSurvey'])->name('kemitraan.survey.store');
Route::post('kemitraan/survey/verify-passcode', [App\Http\Controllers\KemitraanController::class, 'verifySurveyPasscode'])
    ->middleware('throttle:10,1')
    ->name('kemitraan.survey.verify-passcode');
Route::post('kemitraan/form/verify-passcode', [App\Http\Controllers\KemitraanController::class, 'verifyFormPasscode'])
    ->middleware('throttle:10,1')
    ->name('kemitraan.form.verify-passcode');
Route::get('kemitraan/fully-booked-dates', [App\Http\Controllers\KemitraanController::class, 'fullyBookedDates'])->name('kemitraan.fullyBookedDates');
Route::get('kemitraan/statistics/row1', [App\Http\Controllers\KemitraanController::class, 'getFilteredRow1Statistics'])->name('kemitraan.statistics.row1');

// Company evaluation survey (public, intentionally not linked in the Walk In Interview menu)
Route::get('/survei-evaluasi-perusahaan', [CompanyEvaluationSurveyController::class, 'index'])
    ->name('company-evaluation-survey.index');
Route::post('/survei-evaluasi-perusahaan', [CompanyEvaluationSurveyController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('company-evaluation-survey.store');

// Walk-in Interview Gallery (public)
Route::get('/walkin-gallery/feed', [WalkinGalleryController::class, 'feed'])->name('walkin-gallery.feed');
Route::post('/walkin-gallery/comments', [WalkinGalleryController::class, 'storeComment'])
    ->middleware('throttle:5,1')
    ->name('walkin-gallery.comments.store');

// Walk-in Schedule (company-specific, public)
Route::get('/walkin-schedule/company', [App\Http\Controllers\KemitraanController::class, 'companyWalkinSchedule'])
    ->name('walkin-schedule.company');

Route::get('/kebijakan-privasi', function () {
    return view('kebijakan_privasi');
})->name('kebijakan_privasi');

// Community Forum (CF) - under construction, protected by passcode
Route::get('/cf', [CommunityForumController::class, 'showGate'])->name('cf.gate');
Route::post('/cf/verify-passcode', [CommunityForumController::class, 'verifyPasscode'])
    ->middleware('throttle:10,1')
    ->name('cf.verify-passcode');
Route::get('/cf/underconstruction', [CommunityForumController::class, 'index'])
    ->name('cf.index');
Route::get('/cf/guidelines', [CommunityForumController::class, 'guidelines'])
    ->name('cf.guidelines');
Route::get('/cf/thread/create', [CommunityForumController::class, 'createThread'])
    ->name('cf.threads.create');
Route::post('/cf/thread', [CommunityForumController::class, 'storeThread'])
    ->middleware('auth')
    ->name('cf.threads.store');
Route::get('/cf/thread/{id}', [CommunityForumController::class, 'showThread'])
    ->whereNumber('id')
    ->name('cf.threads.show');
Route::get('/cf/thread/{id}/edit', [CommunityForumController::class, 'editThread'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.threads.edit');
Route::patch('/cf/thread/{id}', [CommunityForumController::class, 'updateThread'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.threads.update');
Route::delete('/cf/thread/{id}', [CommunityForumController::class, 'destroyThread'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.threads.destroy');
Route::post('/cf/thread/{id}/reply', [CommunityForumController::class, 'storeReply'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.replies.store');
Route::get('/cf/thread/{threadId}/reply/{replyId}/edit', [CommunityForumController::class, 'editReply'])
    ->middleware('auth')
    ->whereNumber('threadId')
    ->whereNumber('replyId')
    ->name('cf.replies.edit');
Route::patch('/cf/thread/{threadId}/reply/{replyId}', [CommunityForumController::class, 'updateReply'])
    ->middleware('auth')
    ->whereNumber('threadId')
    ->whereNumber('replyId')
    ->name('cf.replies.update');
Route::delete('/cf/thread/{threadId}/reply/{replyId}', [CommunityForumController::class, 'destroyReply'])
    ->middleware('auth')
    ->whereNumber('threadId')
    ->whereNumber('replyId')
    ->name('cf.replies.destroy');
Route::post('/cf/thread/{threadId}/reply/{replyId}/toggle-helpful', [CommunityForumController::class, 'toggleHelpfulReply'])
    ->middleware('auth')
    ->whereNumber('threadId')
    ->whereNumber('replyId')
    ->name('cf.replies.toggle-helpful');
Route::post('/cf/thread/{id}/report', [CommunityForumController::class, 'reportThread'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.threads.report');
Route::post('/cf/thread/{threadId}/reply/{replyId}/report', [CommunityForumController::class, 'reportReply'])
    ->middleware('auth')
    ->whereNumber('threadId')
    ->whereNumber('replyId')
    ->name('cf.replies.report');
Route::post('/cf/thread/{id}/toggle-pin', [CommunityForumController::class, 'togglePin'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.threads.toggle-pin');
Route::post('/cf/thread/{id}/toggle-status', [CommunityForumController::class, 'toggleStatus'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.threads.toggle-status');
Route::get('/cf/admin/reports', [CommunityForumController::class, 'reports'])
    ->middleware('auth')
    ->name('cf.admin.reports.index');
Route::get('/cf/admin/trends', [CommunityForumController::class, 'trends'])
    ->middleware('auth')
    ->name('cf.admin.trends.index');
Route::get('/cf/admin/health', [CommunityForumController::class, 'health'])
    ->middleware('auth')
    ->name('cf.admin.health.index');
Route::post('/cf/admin/reports/{id}/status', [CommunityForumController::class, 'updateReportStatus'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.admin.reports.update-status');
Route::get('/cf/admin/reports/export/csv', [CommunityForumController::class, 'exportReportsCsv'])
    ->middleware('auth')
    ->name('cf.admin.reports.export-csv');
Route::get('/cf/notifications', [CommunityForumController::class, 'notifications'])
    ->middleware('auth')
    ->name('cf.notifications.index');
Route::post('/cf/notifications/{id}/read', [CommunityForumController::class, 'markNotificationRead'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.notifications.read');
Route::post('/cf/notifications/read-all', [CommunityForumController::class, 'markAllNotificationsRead'])
    ->middleware('auth')
    ->name('cf.notifications.read-all');
Route::get('/cf/verification', [CommunityForumController::class, 'verification'])
    ->middleware('auth')
    ->name('cf.verification.index');
Route::post('/cf/verification', [CommunityForumController::class, 'storeVerificationRequest'])
    ->middleware('auth')
    ->name('cf.verification.store');
Route::get('/cf/admin/verifications', [CommunityForumController::class, 'verificationAdmin'])
    ->middleware('auth')
    ->name('cf.admin.verifications.index');
Route::post('/cf/admin/verifications/{id}/status', [CommunityForumController::class, 'updateVerificationStatus'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cf.admin.verifications.update-status');
Route::get('/cf/admin/verifications/export/csv', [CommunityForumController::class, 'exportVerificationsCsv'])
    ->middleware('auth')
    ->name('cf.admin.verifications.export-csv');

Route::get('/ketentuan-pengguna', function () {
    return view('ketentuan_pengguna');
})->name('ketentuan_pengguna');

// Topic Data download route
Route::get('/topic-data/download/{id}', [App\Http\Controllers\TopicDataController::class, 'download'])->name('topicdata.download');

Route::get('/datasets', [App\Http\Controllers\DatasetController::class, 'index'])->name('datasets.index');

Route::get('/media-sosial', function () {
    return view('media_sosial');
})->name('media_sosial');

Route::get('/lapor-loker', [LaporLokerController::class, 'index'])->name('lapor-loker.index');
Route::post('/lapor-loker', [LaporLokerController::class, 'store'])->name('lapor-loker.store');
Route::post('/lapor-loker/bulk', [LaporLokerController::class, 'storeBulk'])->name('lapor-loker.bulk-store');
Route::get('/lapor-loker/bulk-template', [LaporLokerController::class, 'downloadBulkTemplate'])->name('lapor-loker.bulk-template');

Route::get('/pusat-bantuan', function () {
    return view('pusat_bantuan');
})->name('pusat_bantuan');

Route::get('/miniJobi', [MiniJobiController::class, 'index'])->name('minijobi.index');
Route::get('/miniJobi/{id}', [MiniJobiController::class, 'show'])
    ->whereNumber('id')
    ->name('minijobi.show');
Route::post('/miniJobi/{id}/apply', [MiniJobiApplicationController::class, 'store'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('minijobi.apply');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/publikasi', [App\Http\Controllers\PublikasiController::class, 'index'])->name('publikasi.index');

// Mini Video Player routes
Route::get('/mini-videos', [MiniVideoController::class, 'index'])->name('mini-videos.index');
// (Optional: for admin panel or API use)
Route::post('/mini-videos', [MiniVideoController::class, 'store'])->name('mini-videos.store');
Route::delete('/mini-videos/{id}', [MiniVideoController::class, 'destroy'])->name('mini-videos.destroy');

Route::post('/news/{id}/like', [App\Http\Controllers\NewsController::class, 'like'])->name('news.like');
Route::get('/news/{id}/like', [App\Http\Controllers\NewsController::class, 'likeStatus'])->name('news.like');

// Public API: Highlight statistics for "Highlight Pasar Kerja" section
Route::get('/api/highlight-statistics', [HighlightStatisticController::class, 'index'])
    ->name('api.highlight-statistics');

// Public API: Information records (with file_url, iframe_url, etc.)
Route::get('/api/information', [InformationController::class, 'index'])
    ->name('api.information.index');
