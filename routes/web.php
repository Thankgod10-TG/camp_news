<?php

use App\Http\Controllers\Admin\AdminMainController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterAnnouncementController;
use App\Http\Controllers\MasterEventController;
use App\Http\Controllers\MasterPostController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewContentNotification;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/test-notification', function () {

    $user = User::first();

    $post = Post::first();

    if (!$user) {
        return 'No user found.';
    }

    if (!$post) {
        return 'No post found.';
    }

    $user->notify(
        new NewContentNotification(
            $post,
            'post'
        )
    );

    return 'Notification sent successfully!';
});

Route::middleware('auth')->group(function () {

    Route::post(
        '/notifications/mark-all-read',
        [NotificationController::class, 'markAllRead']
    )->name('notifications.markAllRead');

});



//Admin Routes
Route::middleware(['auth', 'verified', "rolemanager:admin"])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::controller(AdminMainController::class)->group(function () {
            Route::get('/dashboard', 'index')->name('admin.dashboard');
        });


        Route::controller(SettingsController::class)->group(function () {
            Route::get('/settings', 'index')->name('admin.settings');
            Route::put('/settings/profile', 'updateProfile')->name('admin.settings.profile.update');
            Route::put('/settings/profile-photo', 'updateProfilePhoto')->name('admin.settings.profile-photo.update');
            Route::put('/settings/password', 'updatePassword')->name('admin.settings.password.update');
            Route::put('/settings/preferences', 'updatePreferences')->name('admin.settings.preferences.update');
            Route::post('/settings/clear-cache', 'clearCache')->name('admin.settings.cache.clear');
        });

        Route::controller(PostController::class)->group(function () {

            // Post Management
            Route::get('/post/manage', 'manage')
                ->name('admin.post.manage');

            // Review Post Management
            Route::get('/post/review/manage', 'review_manage')
                ->name('admin.post.review.manage');

            // View Single Post
            Route::get('/post/{post}', 'show')
                ->name('admin.post.show');

            // Verify Post
            Route::put('/post/{post}/verify', 'verify')
                ->name('admin.post.verify');

            // Mark Post as Not Verified
            Route::put('/post/{post}/not-verified', 'notVerified')
                ->name('admin.post.not-verified');

            // Mark Post as Fake
            Route::put('/post/{post}/fake', 'markFake')
                ->name('admin.post.fake');

            // Delete Post
            Route::delete('/post/{post}', 'destroy')
                ->name('admin.post.destroy');

        });

        Route::controller(AnnouncementController::class)->group(function () {
            Route::get('/announcement/create', 'index')->name('create.announcement');
            Route::get('/announcement/manage', 'manage_announcement')->name('manage.announcement');
        });

        Route::controller(CategoryController::class)->group(function () {
            Route::get('/category', 'index')
                ->name('admin.category.index');

            Route::post('/category', 'store')
                ->name('admin.category.store');

            Route::put('/category/{category}', 'update')
                ->name('admin.category.update');

            Route::patch('/category/{category}/status', 'toggleStatus')
                ->name('admin.category.status');

            Route::delete('/category/{category}', 'destroy')
                ->name('admin.category.destroy');
        });

        Route::controller(EventController::class)->group(function () {
            Route::get('/event/create', 'index')->name('create.event');
            Route::get('/event/manage', 'manage_event')->name('manage.event');
        });

        Route::controller(MasterAnnouncementController::class)->group(function () {
            Route::post('/store/announcement', 'store')->name('store.announcement');
            Route::put('/announcement/update/{id}', 'update')->name('announcement.update');
            Route::put('/announcement/publish/{id}', 'publish')->name('announcement.publish');
            Route::put('announcement/{id}/status', 'status')->name('announcement.status');
            Route::delete('/announcement/delete/{id}', 'delete')->name('announcement.delete');
        });

        Route::controller(MasterEventController::class)->group(function () {
            Route::post('/store/event', 'store')->name('store.event');
            Route::put('/event/update/{id}', 'update')->name('event.update');
            Route::put('/event/publish/{id}', 'publish')->name('event.publish');
            Route::put('event/{id}/status', 'status')->name('event.status');
            Route::delete('/event/delete/{id}', 'delete')->name('event.delete');
        });
        Route::controller(UserController::class)->group(function () {
            Route::get('/users', 'index')->name('admin.users.index');
            Route::get('/users/{user}', 'show')->name('admin.users.show');
            Route::delete('/users/{user}', 'destroy')->name('admin.users.destroy');
        });
    });
});

//User Routes
// User Routes

Route::middleware(['auth', 'verified', 'rolemanager:user'])->group(function () {

    Route::prefix('user')->group(function () {

        // Home / Display Routes
        Route::controller(HomeController::class)->group(function () {

            Route::get('/dashboard', 'index')
                ->name('user.dashboard');

            Route::get('/profile', 'profile')
                ->name('user.profile');

            Route::get('/announcement', 'announcements')
                ->name('announcement.show');

            Route::get('/announcement/{slug}', 'announcement')
                ->name('announcement_details.show');

            Route::get('/event', 'events')
                ->name('event.show');

            Route::get('/event/{slug}', 'event_details')
                ->name('event_details.show');

            Route::get('/post', 'posts')
                ->name('post.index');

            // FIXED: post_details
            Route::get('/post_details/{slug}', 'post_details')
                ->name('post_details.show');

            Route::get('/post/{slug}', 'post')
                ->name('post.show');
        });


        // User Post Management Routes
        Route::controller(MasterPostController::class)->group(function () {

            Route::post('/store/post', 'store')
                ->name('store.post');

            Route::get('/manage/post', 'manage_post')
                ->name('manage.post');

            Route::get('/post/{id}/edit', 'edit')
                ->name('user.post.edit');

            Route::put('/post/{id}', 'update')
                ->name('user.post.update');

            Route::delete('/post/{id}', 'destroy')
                ->name('user.post.destroy');

            // Like / Unlike
            Route::post('/post/{post}/like', 'like')
                ->name('post.like');
        });

    });

});

//Student Routes
Route::middleware(['auth', 'verified', "rolemanager:student"])->group(function () {
    Route::prefix('student')->group(function () {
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
