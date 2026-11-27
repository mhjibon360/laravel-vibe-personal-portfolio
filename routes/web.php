<?php

use App\Http\Controllers\Backend\AboutController;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\Backend\BlogCategoryController;
use App\Http\Controllers\Backend\BlogPostController;
use App\Http\Controllers\Backend\ClientController;
use App\Http\Controllers\Backend\ExperienceController;
use App\Http\Controllers\Backend\FeatureController;
use App\Http\Controllers\Backend\HeroTypewriterController;
use App\Http\Controllers\Backend\HomeHeroController;
use App\Http\Controllers\Backend\MaintenanceController;
use App\Http\Controllers\Backend\PortfolioCategoryController;
use App\Http\Controllers\Backend\PortfolioItemController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\SiteCaptionController;
use App\Http\Controllers\Backend\SkillController;
use App\Http\Controllers\Backend\UserMessageController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/blog/tag', [FrontendController::class, 'blogTag'])->name('blog.tag');
Route::get('/blog/category/{blogCategory:slug}', [FrontendController::class, 'blogCategory'])->name('blog.category');
Route::get('/blog/{blogPost:slug}', [FrontendController::class, 'blogDetails'])->name('blog.details');
Route::get('/resume/download', [FrontendController::class, 'downloadResume'])->name('resume.download');
Route::post('/contact', [FrontendController::class, 'contact'])->name('contact.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// start backend routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Define your backend routes here
    Route::controller(BackendController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::get('/profile', 'profile')->name('profile');
        Route::get('/password', 'password')->name('password');
    });

    Route::resource('features', FeatureController::class);
    Route::resource('portfolio-categories', PortfolioCategoryController::class);
    Route::resource('portfolio-items', PortfolioItemController::class);
    Route::resource('skills', SkillController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('blog-categories', BlogCategoryController::class);
    Route::resource('blog-posts', BlogPostController::class);
    Route::post('user-messages/bulk-destroy', [UserMessageController::class, 'bulkDestroy'])->name('user-messages.bulk-destroy');
    Route::post('user-messages/bulk-mark-read', [UserMessageController::class, 'bulkMarkRead'])->name('user-messages.bulk-mark-read');
    Route::post('user-messages/{user_message}/reply', [UserMessageController::class, 'reply'])->name('user-messages.reply');
    Route::resource('user-messages', UserMessageController::class)->except(['create', 'store', 'edit', 'update']);

    Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AboutController::class, 'update'])->name('about.update');
    Route::get('/experience', [ExperienceController::class, 'edit'])->name('experience.edit');
    Route::put('/experience', [ExperienceController::class, 'update'])->name('experience.update');
    Route::get('/home-hero', [HomeHeroController::class, 'edit'])->name('home-hero.edit');
    Route::put('/home-hero', [HomeHeroController::class, 'update'])->name('home-hero.update');
    Route::resource('hero-typewriters', HeroTypewriterController::class);
    Route::get('/site-caption', [SiteCaptionController::class, 'edit'])->name('site-caption.edit');
    Route::put('/site-caption', [SiteCaptionController::class, 'update'])->name('site-caption.update');
    Route::get('/setting', [SettingController::class, 'edit'])->name('setting.edit');
    Route::put('/setting', [SettingController::class, 'update'])->name('setting.update');
    Route::get('/maintenance', [MaintenanceController::class, 'edit'])->name('maintenance.edit');
    Route::put('/maintenance', [MaintenanceController::class, 'update'])->name('maintenance.update');
});

require __DIR__.'/auth.php';
