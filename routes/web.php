<?php

use App\Http\Controllers\Admin\AdminMainController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterAnnouncementController;
use App\Http\Controllers\MasterEventController;
use App\Http\Controllers\MasterPostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//Admin Routes
Route::middleware(['auth', 'verified', "rolemanager:admin"])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::controller(AdminMainController::class)->group(function () {
            Route::get('/dashboard', 'index')->name('admin.dashboard');
            Route::get('/settings', 'setting')->name('admin.settings');
            Route::get('/user/manage', 'manage_user')->name('admin.manage.user');
        });

        Route::controller(PostController::class)->group(function () {
            Route::get('/post/manage', 'index')->name('post.manage');
            Route::get('/post/review/manage', 'review_manage')->name('review.manage');
        });

        Route::controller(AnnouncementController::class)->group(function () {
            Route::get('/announcement/create', 'index')->name('create.announcement');
            Route::get('/announcement/manage', 'manage_announcement')->name('manage.announcement');
        });

        Route::controller(EventController::class)->group(function () {
            Route::get('/event/create', 'index')->name('create.event');
            Route::get('/event/manage', 'manage_event')->name('manage.event');
        });

        Route::controller(MasterAnnouncementController::class)->group(function (){
            Route::post('/store/announcement', 'store')->name('store.announcement');
            Route::put('/announcement/update/{id}','update')->name('announcement.update');
            Route::put('/announcement/publish/{id}','publish')->name('announcement.publish');
            Route::put('announcement/{id}/status', 'status')->name('announcement.status');
            Route::delete('/announcement/delete/{id}','delete')->name('announcement.delete');
        });

        Route::controller(MasterEventController::class)->group(function (){
            Route::post('/store/event', 'store')->name('store.event');
            Route::put('/event/update/{id}','update')->name('event.update');
            Route::put('/event/publish/{id}','publish')->name('event.publish');
            Route::put('event/{id}/status', 'status')->name('event.status');
            Route::delete('/event/delete/{id}','delete')->name('event.delete');
        });

    });
});

Route::middleware(['auth', 'verified', "rolemanager:user"])->group(function(){
    Route::prefix('user')->group(function (){
        Route::controller(HomeController::class)->group(function () {
            Route::get('/dashboard', 'index')->name('user.dashboard');
        });

                Route::controller(MasterPostController::class)->group(function (){
            Route::post('/store/post', 'store')->name('store.post');
        });
    });
});

Route::middleware(['auth', 'verified', "rolemanager:student"])->group(function(){
    Route::prefix('student')->group(function (){
        Route::controller(HomeController::class)->group(function () {
            Route::get('/dashboard', 'index')->name('student.dashboard');
        });
    });
});






Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
