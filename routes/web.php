<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Web\NewsController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| FRONTEND WEBSITE
|--------------------------------------------------------------------------
*/

Route::get('/', [NewsController::class, 'index'])->name('news.index');
Route::get('/search', [NewsController::class, 'search'])->name('news.search');
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->group(function () {

    // DASHBOARD
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // PROFILE
    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('profile');

    // UPLOAD IMAGE SUMMERNOTE — ⚠️ Harus SEBELUM route yang pakai {post} / {id}
    Route::post('/news/upload-image', [PostController::class, 'uploadImage'])
        ->name('news.upload.image');

    // NEWS / POSTS
    Route::get('/news', [PostController::class, 'index'])->name('news.index');
    Route::get('/news/create', [PostController::class, 'create'])->name('news.create');
    Route::post('/news/store', [PostController::class, 'store'])->name('news.store');
    Route::get('/news/edit/{post}', [PostController::class, 'edit'])->name('news.edit');
    Route::put('/news/update/{post}', [PostController::class, 'update'])->name('news.update');
    Route::delete('/news/delete/{post}', [PostController::class,'destroy'])
    ->name('news.delete');

    // CRUD USER
    Route::resource('users', UserController::class);

    // CRUD CATEGORY
    Route::resource('categories', CategoryController::class);
    Route::get('/categories/delete/{id}', [CategoryController::class, 'delete'])
        ->name('categories.delete');
});