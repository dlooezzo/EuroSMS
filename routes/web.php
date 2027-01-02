<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AdPlacementController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\MessageTemplateController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PhoneNumberController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SmsMessageController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/countries', [PublicController::class, 'countries'])->name('countries');
Route::get('/country/{country:slug}', [PublicController::class, 'country'])->name('country');
Route::get('/number/{phoneNumber:slug}/inbox', [PublicController::class, 'inbox'])->name('inbox');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('robots');
Route::get('/blog', [PublicController::class, 'blog'])->name('blog');
Route::get('/blog/{article:slug}', [PublicController::class, 'article'])->name('article');
Route::get('/page/{page:slug}', [PublicController::class, 'page'])->name('page');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->name('contact.submit');

Route::prefix('control-panel')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::resource('countries', CountryController::class)->except(['show']);
        Route::resource('numbers', PhoneNumberController::class)->except(['show']);
        Route::resource('templates', MessageTemplateController::class)->except(['show']);
        Route::delete('messages/bulk', [SmsMessageController::class, 'bulkDestroy'])->name('messages.bulk-destroy');
        Route::post('messages/generate', [SmsMessageController::class, 'generate'])->name('messages.generate');
        Route::resource('messages', SmsMessageController::class)->except(['show']);
        Route::resource('pages', PageController::class)->except(['show']);
        Route::resource('categories', BlogCategoryController::class)->except(['show']);
        Route::resource('articles', ArticleController::class)->except(['show']);
        Route::resource('faqs', FaqController::class)->except(['show']);
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::resource('ads', AdPlacementController::class)->except(['show']);
        Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics');
        Route::resource('contacts', ContactController::class)->except(['create', 'edit', 'store']);
        Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('backups', [BackupController::class, 'store'])->name('backups.store');
        Route::get('backups/{backup}/download', [BackupController::class, 'download'])->name('backups.download');
        Route::post('backups/{backup}/restore', [BackupController::class, 'restore'])->name('backups.restore');
        Route::delete('backups/{backup}', [BackupController::class, 'destroy'])->name('backups.destroy');
        Route::get('activity', [ActivityController::class, 'index'])->name('activity');
    });
});
