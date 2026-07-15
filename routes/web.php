<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\RatingController;
use App\Http\Controllers\Web\CelebrityController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CelebrityAdminController;
use App\Http\Controllers\Api\VoteController;
use App\Http\Controllers\Api\CelebrityController as ApiCelebrityController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

// ============ ФУНКЦІЯ ДЛЯ РОБОТИ З МОВОЮ ============
function setLocaleFromUrl($locale = null)
{
    $available = ['uk', 'ru', 'en'];
    if ($locale && in_array($locale, $available)) {
        Session::put('locale', $locale);
        return $locale;
    }
    return Session::get('locale', 'uk');
}

// ============ API МАРШРУТИ ============
Route::prefix('api/v1')->group(function () {
    Route::get('/pair', [VoteController::class, 'getPair']);
    Route::post('/vote', [VoteController::class, 'vote']);
    Route::get('/rating', [VoteController::class, 'getRating']);
    Route::get('/celebrity/{id}', [VoteController::class, 'getCelebrity']);
    Route::get('/celebrities/search', [ApiCelebrityController::class, 'search']);
});

// ============ WEB МАРШРУТИ (БЕЗ МОВИ) ============
Route::get('/celebrity/{id}', [CelebrityController::class, 'show'])->name('celebrity.show');

// ============ АДМІН МАРШРУТИ (БЕЗ ПЕРЕКЛАДУ) ============
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::middleware('auth')->group(function () {
        Route::resource('celebrities', CelebrityAdminController::class);
        Route::post('celebrities/bulk-upload', [CelebrityAdminController::class, 'bulkUpload'])
            ->name('celebrities.bulk-upload');
    });
});

// ============ МОВНІ МАРШРУТИ ============
Route::group(['prefix' => '{locale?}', 'where' => ['locale' => 'uk|ru|en']], function ($locale = null) {
    
    Route::get('/', function ($locale = null) {
        setLocaleFromUrl($locale);
        return app(HomeController::class)->index();
    })->name('home');
    
    Route::get('/rating', function ($locale = null) {
        setLocaleFromUrl($locale);
        return app(RatingController::class)->index();
    })->name('rating');
});

// Редирект
Route::get('/', function () {
    $locale = Session::get('locale', 'uk');
    return redirect('/' . $locale);
});