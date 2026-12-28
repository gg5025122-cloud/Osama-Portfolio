<?php

use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\PortfolioContactController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\ContactMessageController;
use App\Http\Controllers\Dashboard\SocialLinkController;
use App\Http\Controllers\Dashboard\CertificateController;
use App\Http\Controllers\Dashboard\EducationController;
use App\Http\Controllers\Dashboard\ExperienceController;
use App\Http\Controllers\Dashboard\ProjectImageController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\SkillController;
use App\Http\Controllers\Dashboard\TechnologyController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Middleware\EnsureAdministrator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Application Language
|--------------------------------------------------------------------------
*/

Route::post('/language', function (Request $request) {

    $validated = $request->validate([
        'locale' => ['required', 'in:en,ar'],
        'return_to' => ['nullable', 'string', 'max:4096'],
    ]);

    $request->session()->put(
        'locale',
        $validated['locale']
    );

    $returnTo = $validated['return_to'] ?? '/';

    if (
        ! str_starts_with($returnTo, '/') ||
        str_starts_with($returnTo, '//') ||
        str_contains($returnTo, '\\') ||
        preg_match('/[\x00-\x20\x7f]/', $returnTo)
    ) {
        $returnTo = '/';
    }

    return redirect()->to($returnTo);

})->name('language.update');

/*
|--------------------------------------------------------------------------
| Public Portfolio
|--------------------------------------------------------------------------
*/

Route::get('/', [PortfolioController::class, 'index'])
    ->name('portfolio.index');

Route::get('/projects/{slug}', [PortfolioController::class, 'show'])
    ->name('portfolio.projects.show');

Route::post('/contact', [
    PortfolioContactController::class,
    'store',
])
    ->middleware('throttle:5,1')
    ->name('portfolio.contact.store');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

// Guest Routes
// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('login.store');

    Route::view('/login/failed', 'auth.login-failed')
        ->name('login.failed');

});
/*
|--------------------------------------------------------------------------
| Authenticated Users
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Administrator Dashboard
    |--------------------------------------------------------------------------
    */

    Route::middleware(EnsureAdministrator::class)
        ->prefix('dashboard')
        ->name('dashboard.')
        ->group(function () {

            // Dashboard Overview

            Route::get('/', [DashboardController::class, 'index'])
                ->name('index');

            // Profile Management

            Route::get('/profile', [ProfileController::class, 'edit'])
                ->name('profile.edit');

            Route::put('/profile', [ProfileController::class, 'update'])
                ->name('profile.update');

            Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
                ->name('profile.password.update');

            // Category Management

            Route::resource('categories', CategoryController::class)
                ->except(['show']);

            // Technology Management

            Route::resource('technologies', TechnologyController::class)
                ->except(['show']);

            // Skill Management

            Route::resource('skills', SkillController::class)
                ->except(['show']);

            // Project Management

            Route::resource('projects', ProjectController::class)
                ->except(['show']);

            // Experience Management

            Route::resource('experiences', ExperienceController::class)
                ->except(['show']);

            // Education Management

            Route::resource('educations', EducationController::class)
                ->parameters(['educations' => 'education'])
                ->except(['show']);

            // Certificate Management

            Route::resource('certificates', CertificateController::class)
                ->except(['show']);

            // Social Link Management

            Route::resource('social-links', SocialLinkController::class)
                ->parameters(['social-links' => 'socialLink'])
                ->except(['show']);

            // Contact Message Management

            Route::resource('messages', ContactMessageController::class)
                ->only(['index', 'show', 'update', 'destroy']);

            // Application Settings

            Route::get('/settings', [SettingController::class, 'index'])
                ->name('settings.index');

            Route::put('/settings', [SettingController::class, 'update'])
                ->name('settings.update');

            /*
            |--------------------------------------------------------------------------
            | Project Image Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('projects/{project}/images')
                ->name('projects.images.')
                ->group(function () {

                    Route::get('/', [ProjectImageController::class, 'index'])
                        ->name('index');

                    Route::post('/', [ProjectImageController::class, 'store'])
                        ->name('store');

                    Route::put('/{image}', [ProjectImageController::class, 'update'])
                        ->name('update');

                    Route::delete('/{image}', [ProjectImageController::class, 'destroy'])
                        ->name('destroy');

                });

        });

});
