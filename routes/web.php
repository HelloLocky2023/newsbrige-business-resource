<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Front;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/
Route::get('/', [Front\HomeController::class, 'index'])->name('home');

Route::get('/start-a-business', [Front\ModuleController::class, 'start'])->name('module.start');
Route::get('/run-a-business', [Front\ModuleController::class, 'run'])->name('module.run');
Route::get('/grow-a-business', [Front\ModuleController::class, 'grow'])->name('module.grow');

Route::get('/category/{slug}', [Front\CategoryController::class, 'show'])->name('category.show');
Route::get('/articles/{slug}', [Front\ArticleController::class, 'show'])->name('articles.show');
Route::get('/case-studies', [Front\CaseStudyController::class, 'index'])->name('case-studies.index');
Route::get('/case-studies/{slug}', [Front\CaseStudyController::class, 'show'])->name('case-studies.show');

Route::get('/templates', [Front\TemplateController::class, 'index'])->name('templates.index');
Route::get('/templates/{slug}', [Front\TemplateController::class, 'show'])->name('templates.show');
Route::get('/templates/{slug}/download/{file}', [Front\TemplateController::class, 'download'])
    ->whereNumber('file')->name('templates.download');

Route::get('/tools-resources', [Front\ToolController::class, 'index'])->name('tools.index');
Route::get('/tools-resources/{slug}', [Front\ToolController::class, 'show'])->name('tools.show');
Route::get('/tools-resources/{slug}/visit', [Front\ToolController::class, 'visit'])->name('tools.visit');

Route::get('/search', [Front\SearchController::class, 'index'])->name('search');
Route::get('/about-us', [Front\PageController::class, 'about'])->name('page.about');
Route::get('/privacy', [Front\PageController::class, 'privacy'])->name('page.privacy');
Route::get('/terms', [Front\PageController::class, 'terms'])->name('page.terms');
Route::get('/disclaimer', [Front\PageController::class, 'disclaimer'])->name('page.disclaimer');
Route::get('/copyright', [Front\PageController::class, 'copyright'])->name('page.copyright');

Route::get('/contact', [Front\ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [Front\ContactController::class, 'store'])
    ->middleware('throttle:5,1')->name('contact.store');
Route::post('/newsletter', [Front\NewsletterController::class, 'store'])
    ->middleware('throttle:10,1')->name('newsletter.store');

Route::get('/sitemap.xml', [Front\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [Front\SeoController::class, 'robots'])->name('robots');
// RSS is intentionally not exposed: no route, no feed discovery, no link.

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'showLogin'])->middleware('admin.guest')->name('admin.login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->middleware(['admin.guest', 'throttle:6,1'])->name('admin.login.post');
    Route::post('/logout', [Admin\AuthController::class, 'logout'])->middleware('admin.auth')->name('admin.logout');

    Route::middleware(['admin.auth', 'admin.log'])->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/password', [Admin\AuthController::class, 'showPassword'])->name('admin.password');
        Route::post('/password', [Admin\AuthController::class, 'updatePassword'])->name('admin.password.update');

        Route::resource('articles', Admin\ArticleController::class)->except(['show'])->names('admin.articles');
        Route::post('/articles/{article}/status', [Admin\ArticleController::class, 'status'])->name('admin.articles.status');
        Route::get('/articles/{article}/preview', [Admin\ArticleController::class, 'preview'])->name('admin.articles.preview');

        Route::resource('templates', Admin\TemplateController::class)->except(['show'])->names('admin.templates');
        Route::post('/templates/{template}/files', [Admin\TemplateController::class, 'uploadFile'])->name('admin.templates.files.upload');
        Route::delete('/templates/{template}/files/{file}', [Admin\TemplateController::class, 'deleteFile'])->name('admin.templates.files.delete');

        Route::resource('resources', Admin\ResourceController::class)->except(['show'])->names('admin.resources');
        Route::resource('categories', Admin\CategoryController::class)->except(['show'])->names('admin.categories');

        Route::get('/messages', [Admin\MessageController::class, 'index'])->name('admin.messages.index');
        Route::get('/messages/{message}', [Admin\MessageController::class, 'show'])->name('admin.messages.show');
        Route::post('/messages/{message}/status', [Admin\MessageController::class, 'status'])->name('admin.messages.status');
        Route::delete('/messages/{message}', [Admin\MessageController::class, 'destroy'])->name('admin.messages.destroy');

        Route::get('/configs', [Admin\SiteConfigController::class, 'index'])->name('admin.configs.index');
        Route::post('/configs', [Admin\SiteConfigController::class, 'update'])->name('admin.configs.update');

        Route::get('/releases', [Admin\ReleaseController::class, 'index'])->name('admin.releases.index');
        Route::post('/releases', [Admin\ReleaseController::class, 'store'])->name('admin.releases.store');
        Route::delete('/releases/{release}', [Admin\ReleaseController::class, 'destroy'])->name('admin.releases.destroy');

        Route::get('/subscribers', [Admin\SubscriberController::class, 'index'])->name('admin.subscribers.index');
        Route::get('/logs', [Admin\OperationLogController::class, 'index'])->name('admin.logs.index');

        Route::get('/ai', [Admin\AIController::class, 'index'])->name('admin.ai.index');
        Route::post('/ai/{action}', [Admin\AIController::class, 'run'])
            ->whereIn('action', ['polish', 'quality', 'seo', 'summary', 'category'])
            ->middleware('throttle:20,1')->name('admin.ai.run');
    });
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
