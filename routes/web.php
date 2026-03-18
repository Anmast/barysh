<?php

// ============================================================
// routes/web.php  (ЗАМЕНИТЬ ПОЛНОСТЬЮ)
// ============================================================

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\AdsController;
use App\Http\Controllers\Public\PlacesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\AdsController as AdminAdsController;
use Illuminate\Support\Facades\Route;

// Публичные маршруты
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('news')->name('news.')->group(function () {
    Route::get('/',                [NewsController::class, 'index'])->name('index');
    Route::get('/submit',          [\App\Http\Controllers\Public\NewsSubmissionController::class, 'create'])->name('submit')->middleware('auth');
    Route::post('/submit',         [\App\Http\Controllers\Public\NewsSubmissionController::class, 'store'])->name('submit.store')->middleware('auth');
    Route::get('/{category}',      [NewsController::class, 'byCategory'])->name('category');
    Route::get('/{category}/{slug}',[NewsController::class, 'show'])->name('show');
});

Route::prefix('ads')->name('ads.')->group(function () {
    Route::get('/',              [\App\Http\Controllers\Public\AdsController::class, 'index'])->name('index');
    Route::get('/create',        [\App\Http\Controllers\Public\AdsController::class, 'create'])->name('create');
    Route::post('/',             [\App\Http\Controllers\Public\AdsController::class, 'store'])->name('store');
    Route::get('/{slug}/edit',   [\App\Http\Controllers\Public\AdsController::class, 'edit'])->name('edit')->middleware('auth');
    Route::put('/{slug}',        [\App\Http\Controllers\Public\AdsController::class, 'update'])->name('update')->middleware('auth');
    Route::get('/{slug}',        [\App\Http\Controllers\Public\AdsController::class, 'showOrCategory'])->name('show');
});

Route::prefix('places')->name('places.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Public\PlacesController::class, 'index'])->name('index');
    Route::get('/{slug}', [\App\Http\Controllers\Public\PlacesController::class, 'showOrCategory'])->name('show');
});
Route::prefix('services')->name('services.')->group(function () {
    Route::get('/',         [\App\Http\Controllers\Public\ServicesController::class, 'index'])->name('index');
    Route::get('/create',   [\App\Http\Controllers\Public\ServicesController::class, 'create'])->name('create')->middleware('auth');
    Route::post('/',        [\App\Http\Controllers\Public\ServicesController::class, 'store'])->name('store')->middleware('auth');
    Route::get('/{slug}/edit', [\App\Http\Controllers\Public\ServicesController::class, 'edit'])->name('edit')->middleware('auth');
    Route::put('/{slug}',   [\App\Http\Controllers\Public\ServicesController::class, 'update'])->name('update')->middleware('auth');
    Route::get('/{slug}',   [\App\Http\Controllers\Public\ServicesController::class, 'showOrCategory'])->name('show');
});
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Public\EventsController::class, 'index'])->name('index');
    Route::get('/{slug}', [\App\Http\Controllers\Public\EventsController::class, 'show'])->name('show');
});
// sitemap
Route::get('/sitemap.xml', function () {
    $posts    = \App\Models\Post::published()->get();
    $places   = \App\Models\Place::active()->get();
    $services = \App\Models\Service::active()->get();
    $events   = \App\Models\Event::upcoming()->get();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= view('sitemap', compact('posts', 'places', 'services', 'events'))->render();

    return response($xml, 200)->header('Content-Type', 'application/xml');
});


// ── КОММЕНТАРИИ ──────────────────────────────────────────────
Route::post('/comments',              [\App\Http\Controllers\Public\CommentController::class, 'store'])->name('comments.store')->middleware('auth');
Route::delete('/comments/{comment}',  [\App\Http\Controllers\Public\CommentController::class, 'destroy'])->name('comments.destroy')->middleware('auth');
Route::get('/comments/captcha',       [\App\Http\Controllers\Public\CommentController::class, 'captcha'])->name('comments.captcha');
Route::post('/comments/{comment}/react', [\App\Http\Controllers\Public\CommentController::class, 'react'])->name('comments.react')->middleware('auth');

// ── ЛИЧНЫЙ КАБИНЕТ ───────────────────────────────────────────
Route::prefix('profile')->name('profile.')->middleware('auth')->group(function () {
    Route::get('/',          [\App\Http\Controllers\Public\ProfileController::class, 'index'])->name('index');
    Route::get('/edit',      [\App\Http\Controllers\Public\ProfileController::class, 'edit'])->name('edit');
    Route::put('/',          [\App\Http\Controllers\Public\ProfileController::class, 'update'])->name('update');
    Route::put('/password',  [\App\Http\Controllers\Public\ProfileController::class, 'updatePassword'])->name('password');
    Route::get('/ads',       [\App\Http\Controllers\Public\ProfileController::class, 'ads'])->name('ads');
    Route::get('/services',  [\App\Http\Controllers\Public\ProfileController::class, 'services'])->name('services');
    Route::get('/news',      [\App\Http\Controllers\Public\ProfileController::class, 'news'])->name('news');
});

// ── АВТОРИЗАЦИЯ ──────────────────────────────────────────────
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Регистрация
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

// OAuth — Telegram (отдельно — GET с параметрами от виджета)
Route::get('/auth/telegram',          [\App\Http\Controllers\Auth\SocialAuthController::class, 'telegramDeepLinkInit'])->name('auth.telegram');
Route::get('/auth/telegram/wait',     [\App\Http\Controllers\Auth\SocialAuthController::class, 'telegramWaitStatus'])->name('auth.telegram.wait');
Route::post('/auth/telegram/bot', [\App\Http\Controllers\Auth\SocialAuthController::class, 'telegramBotWebhook'])->name('auth.telegram.bot');
Route::get('/auth/telegram/callback', [\App\Http\Controllers\Auth\SocialAuthController::class, 'telegramCallback'])->name('auth.telegram.callback');

// OAuth — Socialite (Google, Яндекс, Mail.ru)
Route::get('/auth/{provider}', [\App\Http\Controllers\Auth\SocialAuthController::class, 'redirect'])
    ->where('provider', 'google|yandex|mailru')
    ->name('auth.oauth.redirect');
Route::get('/auth/{provider}/callback', [\App\Http\Controllers\Auth\SocialAuthController::class, 'callback'])
    ->where('provider', 'google|yandex|mailru')
    ->name('auth.oauth.callback');

// Админка
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin:editor'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('sections/{section}/categories', [\App\Http\Controllers\Admin\SectionsController::class, 'categories'])->name('sections.categories');
    Route::resource('sections', \App\Http\Controllers\Admin\SectionsController::class);

    // Предложенные новости — ПЕРЕД resource чтобы не перехватывалось как {post}
    Route::get('news/submissions',                     [\App\Http\Controllers\Admin\NewsSubmissionsController::class, 'index'])->name('news.submissions.index');
    Route::get('news/submissions/{submission}',        [\App\Http\Controllers\Admin\NewsSubmissionsController::class, 'show'])->name('news.submissions.show');
    Route::put('news/submissions/{submission}/approve',[\App\Http\Controllers\Admin\NewsSubmissionsController::class, 'approve'])->name('news.submissions.approve');
    Route::put('news/submissions/{submission}/reject', [\App\Http\Controllers\Admin\NewsSubmissionsController::class, 'reject'])->name('news.submissions.reject');

    Route::resource('news', AdminNewsController::class)->parameters(['news' => 'post']);

    Route::get('ads',              [AdminAdsController::class, 'index'])->name('ads.index');
    Route::get('ads/create',       [AdminAdsController::class, 'create'])->name('ads.create');
    Route::post('ads',             [AdminAdsController::class, 'store'])->name('ads.store');
    Route::get('ads/{ad}/edit',    [AdminAdsController::class, 'edit'])->name('ads.edit');
    Route::put('ads/{ad}',         [AdminAdsController::class, 'update'])->name('ads.update');
    Route::get('ads/{ad}',         [AdminAdsController::class, 'show'])->name('ads.show');
    Route::put('ads/{ad}/approve', [AdminAdsController::class, 'approve'])->name('ads.approve');
    Route::put('ads/{ad}/reject',  [AdminAdsController::class, 'reject'])->name('ads.reject');

    Route::resource('places', \App\Http\Controllers\Admin\PlacesController::class);
    Route::resource('services', \App\Http\Controllers\Admin\ServicesController::class);
    Route::get('services/{service}/show',    [\App\Http\Controllers\Admin\ServicesController::class, 'show'])->name('services.show');
    Route::put('services/{service}/approve', [\App\Http\Controllers\Admin\ServicesController::class, 'approve'])->name('services.approve');
    Route::put('services/{service}/reject',  [\App\Http\Controllers\Admin\ServicesController::class, 'reject'])->name('services.reject');
    Route::put('services/{service}/publish', [\App\Http\Controllers\Admin\ServicesController::class, 'publish'])->name('services.publish');
    Route::put('services/{service}/expire',  [\App\Http\Controllers\Admin\ServicesController::class, 'expire'])->name('services.expire');

    // Тарифы услуг
    Route::resource('service-tariffs', \App\Http\Controllers\Admin\ServiceTariffsController::class)->names('service_tariffs');
    Route::resource('events', \App\Http\Controllers\Admin\EventsController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoriesController::class);

    // Комментарии
    Route::get('comments',                    [\App\Http\Controllers\Admin\CommentsController::class, 'index'])->name('comments.index');
    Route::put('comments/{comment}/approve',  [\App\Http\Controllers\Admin\CommentsController::class, 'approve'])->name('comments.approve');
    Route::put('comments/{comment}/reject',   [\App\Http\Controllers\Admin\CommentsController::class, 'reject'])->name('comments.reject');
    Route::delete('comments/{comment}',       [\App\Http\Controllers\Admin\CommentsController::class, 'destroy'])->name('comments.destroy');
    Route::post('comments/users/{user}/ban',  [\App\Http\Controllers\Admin\CommentsController::class, 'ban'])->name('comments.ban');
    Route::delete('comments/users/{user}/ban',[\App\Http\Controllers\Admin\CommentsController::class, 'unban'])->name('comments.unban');
    Route::resource('users', \App\Http\Controllers\Admin\UsersController::class)->middleware('admin:admin');
    Route::put('users/{user}/toggle', [\App\Http\Controllers\Admin\UsersController::class, 'toggleActive'])->name('users.toggle')->middleware('admin:admin');
    Route::put('ads/{ad}/extend', [\App\Http\Controllers\Admin\AdsController::class, 'extend'])->name('ads.extend');
    Route::delete('ads/{ad}/delete', [\App\Http\Controllers\Admin\AdsController::class, 'delete'])->name('ads.delete');
    Route::put('ads/{ad}/archive', [\App\Http\Controllers\Admin\AdsController::class, 'archive'])->name('ads.archive');

    
});


