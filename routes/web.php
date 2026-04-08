<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\SearchBarController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return view('welcome');
});

//Route Post---------------------------------------------------------------------------------------
Route::middleware('auth')->group(function () { //ca permet de ridiriger a login si pas connecter demande l"accord de auth (qui est l'authentificaiton breez)
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::post('/posts/edit', [PostController::class, 'feed'])->name('posts.feed');
    Route::get('/posts/search', [PostController::class, 'search'])->name('posts.search');
    Route::get('/posts/{id}', [PostController::class, 'edit'])->name('posts.edit');
    Route::patch('/posts/{id}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
});

//Route Like/UnLike--------------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::post('/posts/{postId}/like', [LikeController::class, 'like'])->name('like');
    Route::post('/posts/{postId}/unlike', [LikeController::class, 'unlike'])->name('unlike');
});

//Route Comments-----------------------------------------------------------------------------------
Route::middleware('auth')->group(function (){
    Route::post('/posts/{postId}/comment', [CommentController::class, 'store'])->name('comments.store');
});

//Route Dashboard----------------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');
});

//Route feed---------------------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/feed', [PostController::class, 'feed'])->name('feed');
});

//Route userView-----------------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');
});

//Route Chat---------------------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{id}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{id}', [ChatController::class, 'store'])->name('chat.store');
});

//Route Notifications------------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

//Route Tags---------------------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
    Route::get('/tags/{tag}', [TagController::class, 'show'])->name('tags.show');
});

//Route Profile------------------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile/setting', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/setting', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/setting', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Route Admin--------------------------------------------------------------------------------------
Route::middleware(['auth', 'admin'])->group( function() {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/feed', [AdminController::class, 'AdminFeed'])->name('admin.feed');
    Route::get('/admin/userFeed', [AdminController::class, 'AdminUser'])->name('admin.userFeed');
    Route::get('/admin/userGestion', [AdminController::class, 'adminUserGestion'])->name('admin.userGestion');
    Route::Patch('/admin/userGestion/{id}', [AdminController::class, 'adminUserRole'])->name('adminUserRole.update');
    Route::delete('/admin/user/{id}', [AdminController::class, 'adminUserDelete'])->name('adminUserDelete.delete');
    Route::get('/admin/posts/{id}', [AdminController::class, 'edit'])->name('admin.edit');//Tout mes id en bas car ca peut géner mes route
    Route::patch('/admin/posts/{id}', [AdminController::class, 'adminPostPatch'])->name('admin.update');
    Route::delete('/admin/posts/{id}', [AdminController::class, 'adminDeletePost'])->name('admin.destroy');
});

require __DIR__.'/auth.php';
