<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserDashboardController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('/', 
    [App\Http\Controllers\FrontendController::class, 'index']
)->name('home');

Route::get('/post/{slug}', 
    [App\Http\Controllers\FrontendController::class, 'show']
)->name('post.show');


// Admin Routes
Route::prefix('admin')
    
    ->middleware(['auth', 'role:Admin'])
    ->group(function () {

        Route::get('/dashboard',
            [App\Http\Controllers\Admin\AdminDashboardController::class, 'index']
        )->name('admin.dashboard');

          Route::resource('categories',
            App\Http\Controllers\Admin\CategoryController::class
        );

          Route::resource('posts',
            App\Http\Controllers\Admin\PostController::class
        );

});



// User Routes

Route::prefix('user')
    ->middleware(['auth', 'role:User'])
    ->group(function () {

        Route::get('/dashboard',
            [App\Http\Controllers\User\UserDashboardController::class, 'index']
        )->name('user.dashboard');
        Route::prefix('user')
    ->middleware(['auth', 'role:User'])
    ->group(function () {

        // Dashboard (List own posts)
        Route::get('/dashboard',
            [App\Http\Controllers\User\UserPostController::class, 'index']
        )->name('user.dashboard');

        // Show Create Form
        Route::get('/posts/create',
            [App\Http\Controllers\User\UserPostController::class, 'create']
        )->name('user-posts.create');

        // Store Post
        Route::post('/posts/store',
            [App\Http\Controllers\User\UserPostController::class, 'store']
        )->name('user-posts.store');

        // Edit Form
        Route::get('/posts/{post}/edit',
            [App\Http\Controllers\User\UserPostController::class, 'edit']
        )->name('user-posts.edit');

        // Update Post
        Route::put('/posts/{post}/update',
            [App\Http\Controllers\User\UserPostController::class, 'update']
        )->name('user-posts.update');

        // Delete Post
        Route::delete('/posts/{post}/delete',
            [App\Http\Controllers\User\UserPostController::class, 'destroy']
        )->name('user-posts.delete');

});


});




