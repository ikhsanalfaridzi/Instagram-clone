<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ReelsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StoryController;
use Symfony\Component\HttpKernel\Profiler\Profile;

Route::middleware('guest')->group(function () {
    Route::get('/', [ProfileController::class, 'showLogin'])->name('login');
    Route::post('/', [ProfileController::class, 'storeLogin']);

    Route::get('/register', fn() => view('auth.register'))->name('register');
    Route::post('/register', [ProfileController::class, 'storeRegister']);
});

Route::middleware(['auth', 'isAdmin'])->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/index', [AdminController::class, 'index'])->name('index');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/posts', [AdminController::class, 'posts'])->name('posts');
    Route::post('/posts/{id}/restore', [AdminController::class, 'restorePost'])->name('posts.restore');
    Route::delete('/posts/{id}/force-delete', [AdminController::class, 'forceDeletePost'])->name('posts.forceDelete');
Route::get('/chart', [AdminController::class, 'chart'])->name('chart');

    Route::get('/users/export', [AdminController::class, 'exportAdmin'])->name('users.export');
});

Route::middleware(['auth', 'isUser'])->group(function () {

    // HOME
    Route::get('/home', [ProfileController::class, 'showHome'])->name('home');

     Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
    Route::post('/stories', [StoryController::class, 'upload'])->name('stories.upload');

    Route::get('/notification', [NotificationController::class, 'index'])
     ->name('notification.index');


    // PROFILE
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/export', [ProfileController::class, 'export'])->name('profile.export');

    // FOLLOW
    Route::post('/follow', [FollowController::class, 'store'])->name('follow.store');
    Route::delete('/unfollow', [FollowController::class, 'destroy'])->name('follow.destroy');

    // POSTS
    Route::get('/post/create', [PostController::class, 'create'])->name('post.create');
    Route::post('/post', [PostController::class, 'store'])->name('post.store');
    Route::get('/post/{post}/edit', [PostController::class, 'edit'])->name('post.edit');
    Route::patch('/post/{post}', [PostController::class, 'update'])->name('post.update');
    Route::delete('/post/{post}', [PostController::class, 'destroy'])->name('post.destroy');

    // CHAT
    Route::get('/messages', [ChatController::class, 'index'])->name('messages');
    Route::get('/messages/get/{user}', [ChatController::class, 'getChat']);
    Route::post('/messages/send', [ChatController::class, 'sendMessage'])->name('messages.send');

    // REELS
    Route::get('/reels', [ReelsController::class, 'index'])->name('reels.index');

    // SEARCH
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');

    // PROFIL PUBLIK — **PALING BAWAH**
    Route::get('/profile/{user:name}', [ProfileController::class, 'showPublicProfile'])
        ->name('profile.public');
});

    // SEARCH
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [ProfileController::class, 'logout'])->name('logout');
});
