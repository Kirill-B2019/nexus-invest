<?php

use App\Http\Controllers\App\AdminController;
use App\Http\Controllers\App\AnalystController;
use App\Http\Controllers\App\BuyerController;
use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\App\EsgController;
use App\Http\Controllers\App\ExpertController;
use App\Http\Controllers\App\InitiatorController;
use App\Http\Controllers\App\LkController;
use App\Http\Controllers\App\LkProfileController;
use App\Http\Controllers\App\LkRoleSwitchController;
use App\Http\Controllers\App\NmessPageController;
use App\Http\Controllers\App\NotificationsController;
use App\Http\Controllers\App\ProjectsController;
use App\Http\Controllers\App\ProjectDocumentController;
use App\Http\Controllers\App\WalletController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
| Личный кабинет и профиль — требуют авторизации. Вход в /lk — по разрешению access-lk.
*/
Route::middleware('auth')->group(function () {
    Route::get('/lk', LkController::class)->middleware('email.verified', 'lk.access')->name('lk');
    Route::post('/lk/switch-role', LkRoleSwitchController::class)->middleware('email.verified', 'lk.access', 'role:super-admin')->name('lk.switch-role');
    Route::get('/lk/investor', [DashboardController::class, 'investor'])->middleware('email.verified', 'lk.access', 'role:super-admin|investor')->name('lk.dashboard.investor');
    Route::get('/lk/initiator', [DashboardController::class, 'initiator'])->middleware('email.verified', 'lk.access', 'role:super-admin|initiator')->name('lk.dashboard.initiator');
    Route::get('/lk/expert', [DashboardController::class, 'expert'])->middleware('email.verified', 'lk.access', 'role:super-admin|expert')->name('lk.dashboard.expert');
    Route::get('/lk/messenger', NmessPageController::class)->middleware('email.verified', 'lk.access', 'messenger.enabled', 'messenger.access')->name('lk.messenger');

    Route::middleware('email.verified', 'lk.access', 'role:super-admin|investor|analyst')->group(function () {
        Route::get('/lk/projects', [ProjectsController::class, 'all'])->name('lk.projects.all');
        Route::get('/lk/projects/demo/{slug}', [ProjectsController::class, 'demoShow'])->name('lk.projects.demo');
    });

    Route::middleware('email.verified', 'lk.access', 'role:super-admin|investor')->group(function () {
        Route::get('/lk/portfolio', [ProjectsController::class, 'portfolio'])->name('lk.portfolio');
        Route::get('/lk/reports', [WalletController::class, 'reports'])->name('lk.reports');
        Route::get('/lk/strategy', [WalletController::class, 'strategy'])->name('lk.strategy');
    });

    Route::middleware('email.verified', 'lk.access', 'role:super-admin|initiator')->group(function () {
        Route::get('/lk/projects/my', [ProjectsController::class, 'my'])->name('lk.projects.my');
        Route::get('/lk/projects/create', [ProjectsController::class, 'create'])->name('lk.projects.create');
        Route::get('/lk/projects/{project}', [ProjectsController::class, 'show'])->name('lk.projects.show');
        Route::post('/lk/projects', [ProjectsController::class, 'store'])->name('lk.projects.store');
        Route::get('/lk/projects/{project}/edit', [ProjectsController::class, 'edit'])->name('lk.projects.edit');
        Route::patch('/lk/projects/{project}', [ProjectsController::class, 'update'])->name('lk.projects.update');
        Route::post('/lk/projects/{project}/submit', [ProjectsController::class, 'submit'])->name('lk.projects.submit');
        Route::delete('/lk/projects/{project}/documents/{document}', [ProjectsController::class, 'deleteDocument'])->name('lk.projects.document.delete');
        Route::get('/lk/projects/{project}/documents/{document}/download', [ProjectDocumentController::class, 'download'])->name('lk.projects.document.download');
        Route::delete('/lk/projects/{project}/images/{image}', [ProjectsController::class, 'deleteImage'])->name('lk.projects.image.delete');
        Route::get('/lk/initiator/reports', [InitiatorController::class, 'reports'])->name('lk.initiator.reports');
        Route::get('/lk/initiator/wizard', [InitiatorController::class, 'wizard'])->name('lk.project.wizard');
    });

    Route::get('/lk/wallet', [WalletController::class, 'wallet'])
        ->middleware('email.verified', 'lk.access', 'role:super-admin|investor|initiator')
        ->name('lk.wallet');

    Route::middleware('email.verified', 'lk.access', 'role:super-admin|expert')->group(function () {
        Route::get('/lk/expert/queue', [ExpertController::class, 'queue'])->name('lk.expert.queue');
        Route::get('/lk/expert/review/{applicationId?}', [ExpertController::class, 'review'])->name('lk.expert.review');
    });

    Route::middleware('email.verified', 'lk.access', 'role:super-admin|esg')->group(function () {
        Route::get('/lk/esg', [EsgController::class, 'dashboard'])->name('lk.dashboard.esg');
        Route::get('/lk/esg/registry', [EsgController::class, 'registry'])->name('lk.esg.registry');
        Route::get('/lk/esg/assessment/{initiativeId?}', [EsgController::class, 'assessment'])->name('lk.esg.assessment');
        Route::get('/lk/esg/tokens', [EsgController::class, 'tokens'])->name('lk.esg.tokens');
    });

    Route::middleware('email.verified', 'lk.access', 'role:super-admin|analyst')->group(function () {
        Route::get('/lk/analyst', [AnalystController::class, 'dashboard'])->name('lk.dashboard.analyst');
    });

    Route::middleware('email.verified', 'lk.access', 'role:super-admin|buyer')->group(function () {
        Route::get('/lk/buyer', [BuyerController::class, 'dashboard'])->name('lk.dashboard.buyer');
        Route::get('/lk/marketplace', [BuyerController::class, 'marketplace'])->name('lk.marketplace');
        Route::get('/lk/orders', [BuyerController::class, 'orders'])->name('lk.orders');
        Route::get('/lk/tokens', [BuyerController::class, 'tokens'])->name('lk.tokens');
    });

    Route::middleware('email.verified', 'lk.access', 'role:super-admin|admin')->group(function () {
        Route::get('/lk/admin/dashboard', [AdminController::class, 'dashboard'])->name('lk.dashboard.admin');
    });

    Route::get('/lk/profile/kyc', [LkProfileController::class, 'kyc'])
        ->middleware('email.verified', 'lk.access')
        ->name('lk.profile.kyc');

    Route::middleware('email.verified', 'lk.access')->prefix('lk/notifications')->name('lk.notifications.')->group(function () {
        Route::get('/', [NotificationsController::class, 'index'])->name('index');
        Route::get('/dropdown', [NotificationsController::class, 'dropdown'])->name('dropdown');
        Route::post('/read-all', [NotificationsController::class, 'markAllRead'])->name('mark-all-read');
        Route::post('/{id}/read', [NotificationsController::class, 'markRead'])->name('mark-read');
    });

    require __DIR__.'/lk-api.php';

    Route::redirect('/dashboard', '/lk', 301)->middleware('lk.access');

    Route::get('/profile', [ProfileController::class, 'edit'])->middleware('lk.access')->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->middleware('lk.access')->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->middleware('lk.access')->name('profile.destroy');
});
