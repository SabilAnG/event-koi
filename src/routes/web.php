<?php

use App\Http\Controllers\Web\Admin\ContestantManagementController as AdminContestantController;
use App\Http\Controllers\Web\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Web\Admin\EventCategoryController as AdminEventCategoryController;
use App\Http\Controllers\Web\Admin\EventManagementController;
use App\Http\Controllers\Web\Admin\JudgeController as AdminJudgeController;
use App\Http\Controllers\Web\Admin\LeagueManagementController;
use App\Http\Controllers\Web\Admin\OrganizationManagementController as AdminOrgController;
use App\Http\Controllers\Web\Admin\PaymentManagementController as AdminPaymentController;
use App\Http\Controllers\Web\Admin\RankingController as AdminRankingController;
use App\Http\Controllers\Web\Admin\RegistrationApprovalController;
use App\Http\Controllers\Web\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Web\Admin\UserManagementController as AdminUserController;
use App\Http\Controllers\Web\Admin\VenueController as AdminVenueController;
use App\Http\Controllers\Web\League\LeagueController;
use App\Http\Controllers\Web\Auth\EmailVerificationController;
use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\Auth\PasswordResetController;
use App\Http\Controllers\Web\Auth\RegisterController;
use App\Http\Controllers\Web\ContestantController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\EventController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\Judge\ScoringController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\OrganizationController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\TwoFactorController;
use App\Http\Controllers\Web\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Web\Admin\BankAccountController as AdminBankAccountController;
use App\Http\Controllers\Web\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Web\Admin\ExportController as AdminExportController;
use App\Http\Controllers\Web\Admin\PaymentVerificationController as AdminPaymentVerificationController;
use App\Http\Controllers\Web\Admin\SearchController as AdminSearchController;
use App\Http\Controllers\Web\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Web\Payment\InvoicePdfController;
use App\Http\Controllers\Web\Payment\ManualTransferController;
use App\Http\Controllers\Web\Payment\PaymentController;
use App\Http\Controllers\Web\Public\CheckinController;
use App\Http\Controllers\Web\Public\DocumentVerificationController;
use App\Http\Controllers\Web\Public\LeaderboardController;
use App\Http\Controllers\Web\Public\TicketPdfController;
use App\Http\Controllers\Web\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/metrics', \App\Http\Controllers\MetricsController::class)
    ->withoutMiddleware([\App\Http\Middleware\ResolveOrganization::class])
    ->name('metrics');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{slug}/leaderboard', LeaderboardController::class)->name('events.leaderboard');

Route::get('/checkin/{code}', [CheckinController::class, 'confirm'])
    ->where('code', '[A-Za-z0-9\-]+')->name('checkin.confirm');

// Verifikasi keaslian dokumen (public — bisa diakses siapa saja via QR)
Route::get('/verifikasi/{code}', [DocumentVerificationController::class, 'show'])
    ->where('code', '[A-Za-z0-9\-]+')
    ->name('document.verify');

Route::get('/leagues',          [LeagueController::class, 'index'])->name('leagues.index');
Route::get('/leagues/{league}', [LeagueController::class, 'show'])->name('leagues.show');

// Guest auth (with rate limit on register/login to prevent spam)
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register'])->middleware('throttle:3,10');

    // Lupa password
    Route::get('/forgot-password',  [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:3,10')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password',  [PasswordResetController::class, 'reset'])->middleware('throttle:5,10')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Email verification flow
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('verification.send');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profile
    Route::get('/profile',          [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile',          [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile/avatar',[ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');

    // 2FA
    Route::get('/profile/two-factor',         [TwoFactorController::class, 'show'])->name('profile.two-factor');
    Route::post('/profile/two-factor/enable', [TwoFactorController::class, 'enable'])->name('profile.two-factor.enable');
    Route::post('/profile/two-factor/confirm',[TwoFactorController::class, 'confirm'])->name('profile.two-factor.confirm');
    Route::delete('/profile/two-factor',      [TwoFactorController::class, 'disable'])->name('profile.two-factor.disable');

    // Notifications
    Route::get('/notifications',                   [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/dropdown',          [NotificationController::class, 'dropdown'])->name('notifications.dropdown');
    Route::post('/notifications/{id}/read',        [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read',    [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

    Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');
    Route::post('/organizations/{organization}/switch', [OrganizationController::class, 'switch'])->name('organizations.switch');

    Route::resource('contestants', ContestantController::class);

    Route::get('/events/{event}/register', [RegistrationController::class, 'create'])->name('registrations.create');
    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::get('/registrations',            [RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{registration}', [RegistrationController::class, 'show'])->name('registrations.show');

    Route::get('/invoices/{invoice}', [PaymentController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/status', [PaymentController::class, 'status'])->name('invoices.status');
    Route::post('/invoices/{invoice}/pay', [PaymentController::class, 'pay'])->name('invoices.pay');
    Route::get('/invoices/{invoice}/pdf', InvoicePdfController::class)->name('invoices.pdf');

    // Manual transfer upload
    Route::post('/invoices/{invoice}/manual-transfer', [ManualTransferController::class, 'store'])->name('payments.manual.store');
    Route::delete('/invoices/{invoice}/manual-transfer/{payment}', [ManualTransferController::class, 'destroy'])->name('payments.manual.destroy');

    Route::get('/tickets/{item}/pdf', TicketPdfController::class)->name('tickets.pdf');

    // Judge area
    Route::middleware('role:judge|super-admin')->prefix('judge')->name('judge.')->group(function () {
        Route::get('/events',                  [ScoringController::class, 'eventList'])->name('events');
        Route::get('/events/{event}/score',    [ScoringController::class, 'panel'])->name('panel');
        Route::post('/events/{event}/score',   [ScoringController::class, 'store'])->name('store');
    });

    // Admin area
    Route::middleware('role:super-admin|eo-admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        // Global search
        Route::get('/search',       [AdminSearchController::class, 'index'])->name('search');
        Route::get('/search/quick', [AdminSearchController::class, 'quick'])->name('search.quick');

        // Exports
        Route::get('/export/registrations', [AdminExportController::class, 'registrations'])->name('export.registrations');
        Route::get('/export/contestants',   [AdminExportController::class, 'contestants'])->name('export.contestants');
        Route::get('/export/rankings',      [AdminExportController::class, 'rankings'])->name('export.rankings');
        Route::get('/export/invoices',      [AdminExportController::class, 'invoices'])->name('export.invoices');

        Route::resource('events', EventManagementController::class)->except(['show']);

        // Event categories
        Route::get('/events/{event}/categories',                [AdminEventCategoryController::class, 'index'])->name('events.categories.index');
        Route::post('/events/{event}/categories',               [AdminEventCategoryController::class, 'store'])->name('events.categories.store');
        Route::put('/events/{event}/categories/{category}',     [AdminEventCategoryController::class, 'update'])->name('events.categories.update');
        Route::delete('/events/{event}/categories/{category}',  [AdminEventCategoryController::class, 'destroy'])->name('events.categories.destroy');

        Route::get('/registrations', [RegistrationApprovalController::class, 'index'])->name('registrations.index');
        Route::post('/registrations/bulk-approve', [RegistrationApprovalController::class, 'bulkApprove'])->name('registrations.bulkApprove');
        Route::post('/registrations/{registration}/approve', [RegistrationApprovalController::class, 'approve'])->name('registrations.approve');
        Route::post('/registrations/{registration}/reject',  [RegistrationApprovalController::class, 'reject'])->name('registrations.reject');

        Route::resource('leagues', LeagueManagementController::class)->except(['show']);
        Route::post('/leagues/{league}/seasons', [LeagueManagementController::class, 'storeSeason'])->name('leagues.seasons.store');
        Route::post('/seasons/{season}/events',  [LeagueManagementController::class, 'attachEvent'])->name('leagues.seasons.events.attach');
        Route::post('/seasons/{season}/events/{event}/sync', [LeagueManagementController::class, 'syncEvent'])->name('leagues.seasons.events.sync');

        // Venues
        Route::resource('venues', AdminVenueController::class)->except(['show']);

        // Contestants
        Route::get('/contestants',                [AdminContestantController::class, 'index'])->name('contestants.index');
        Route::get('/contestants/{contestant}',   [AdminContestantController::class, 'show'])->name('contestants.show');

        // Judges
        Route::get('/judges',                          [AdminJudgeController::class, 'index'])->name('judges.index');
        Route::post('/judges',                         [AdminJudgeController::class, 'store'])->name('judges.store');
        Route::post('/judges/{judge}/assign',          [AdminJudgeController::class, 'assign'])->name('judges.assign');
        Route::delete('/judge-assignments/{assignment}', [AdminJudgeController::class, 'destroyAssignment'])->name('judges.assignment.destroy');

        // Payments & invoices
        Route::get('/payments',                        [AdminPaymentController::class, 'payments'])->name('payments.index');
        Route::get('/invoices',                        [AdminPaymentController::class, 'invoices'])->name('invoices.index');
        Route::post('/invoices/{invoice}/mark-paid',   [AdminPaymentController::class, 'markPaid'])->name('invoices.markPaid');

        // Payment verification (manual transfer)
        Route::get('/payments/verify',                 [AdminPaymentVerificationController::class, 'index'])->name('payments.verify');
        Route::get('/payments/verify/{payment}',       [AdminPaymentVerificationController::class, 'show'])->name('payments.verify.show');
        Route::post('/payments/{payment}/approve',     [AdminPaymentVerificationController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{payment}/reject',      [AdminPaymentVerificationController::class, 'reject'])->name('payments.reject');

        // Bank accounts
        Route::resource('bank-accounts', AdminBankAccountController::class)->except(['show']);

        // Rankings
        Route::get('/rankings', [AdminRankingController::class, 'index'])->name('rankings.index');

        // Certificate PDF
        Route::get('/rankings/{ranking}/certificate', [AdminCertificateController::class, 'show'])->name('rankings.certificate');

        // Reports
        Route::get('/reports',  [AdminReportController::class, 'index'])->name('reports.index');

        // Super-admin only
        Route::middleware('role:super-admin')->group(function () {
            Route::get('/users',                  [AdminUserController::class, 'index'])->name('users.index');
            Route::get('/users/{user}/edit',      [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}',           [AdminUserController::class, 'update'])->name('users.update');

            Route::resource('organizations', AdminOrgController::class)->except(['show']);

            // Settings
            Route::get('/settings',  [AdminSettingsController::class, 'index'])->name('settings.index');
            Route::put('/settings',  [AdminSettingsController::class, 'update'])->name('settings.update');

            // Activity log
            Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        });
    });
});
