<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewContentNotification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display all posts for administrator moderation.
     */
    public function manage(Request $request): View
    {
        $query = Post::with('user')
            ->latest();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->where(
                    'title',
                    'like',
                    '%' . $search . '%'
                )

                ->orWhere(
                    'body',
                    'like',
                    '%' . $search . '%'
                )

                ->orWhereHas('user', function ($userQuery) use ($search) {

                    $userQuery->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    )

                    ->orWhere(
                        'email',
                        'like',
                        '%' . $search . '%'
                    );

                });

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Moderation Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('moderation_status')) {

            $query->where(
                'moderation_status',
                $request->input('moderation_status')
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Posts
        |--------------------------------------------------------------------------
        */

        $posts = $query
            ->paginate(10)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | Statistics
        |--------------------------------------------------------------------------
        */

        $totalPosts = Post::count();

        $pendingPosts = Post::where(
            'moderation_status',
            'pending'
        )->count();

        $verifiedPosts = Post::where(
            'moderation_status',
            'verified'
        )->count();

        $notVerifiedPosts = Post::where(
            'moderation_status',
            'not_verified'
        )->count();

        $fakePosts = Post::where(
            'moderation_status',
            'fake'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.post.manage',
            compact(
                'posts',
                'totalPosts',
                'pendingPosts',
                'verifiedPosts',
                'notVerifiedPosts',
                'fakePosts'
            )
        );
    }


    /**
     * Display a single post for administrator review.
     */
    public function show(Post $post): View
    {
        $post->load('user');

        return view(
            'admin.post.show',
            compact('post')
        );
    }


    /**
     * Verify and publish a post.
     */
    public function verify(Post $post): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Check whether this post was already verified
        |--------------------------------------------------------------------------
        */

        $alreadyVerified =
            $post->moderation_status === 'verified'
            && $post->status === 'published'
            && $post->is_published;


        /*
        |--------------------------------------------------------------------------
        | Verify + Publish
        |--------------------------------------------------------------------------
        */

        $post->update([

            'moderation_status' => 'verified',

            'status' => 'published',

            'is_published' => true,

            'published_at' =>
                $post->published_at ?? now(),

        ]);


        /*
        |--------------------------------------------------------------------------
        | Notify Only When Newly Verified
        |--------------------------------------------------------------------------
        */

        if (!$alreadyVerified) {

            $this->sendPostNotifications($post);

        }


        return back()->with(
            'success',
            'Post verified, published and users have been notified.'
        );
    }


    /**
     * Mark a post as not verified.
     */
    public function notVerified(Post $post): RedirectResponse
    {
        $post->update([

            'moderation_status' => 'not_verified',

            'status' => 'rejected',

            'is_published' => false,

            'published_at' => null,

        ]);


        /*
        |--------------------------------------------------------------------------
        | Notify Post Creator
        |--------------------------------------------------------------------------
        */

        $this->notifyPostCreator(
            $post,
            'Your post was not verified.'
        );


        return back()->with(
            'success',
            'Post marked as not verified and the author has been notified.'
        );
    }


    /**
     * Mark a post as fake.
     */
    public function markFake(Post $post): RedirectResponse
    {
        $post->update([

            'moderation_status' => 'fake',

            'status' => 'rejected',

            'is_published' => false,

            'published_at' => null,

        ]);


        /*
        |--------------------------------------------------------------------------
        | Notify Post Creator
        |--------------------------------------------------------------------------
        */

        $this->notifyPostCreator(
            $post,
            'Your post has been marked as fake by an administrator.'
        );


        return back()->with(
            'success',
            'Post has been marked as fake and the author has been notified.'
        );
    }


    /**
     * Delete a post.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('admin.post.manage')
            ->with(
                'success',
                'Post deleted successfully.'
            );
    }


    /**
     * Display post review management page.
     */
    public function review_manage(Request $request): View
    {
        $query = Post::with('user');


        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->where(
                    'title',
                    'like',
                    '%' . $search . '%'
                )

                ->orWhere(
                    'body',
                    'like',
                    '%' . $search . '%'
                );

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Moderation Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'moderation_status',
                $request->input('status')
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Posts
        |--------------------------------------------------------------------------
        */

        $posts = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | Statistics
        |--------------------------------------------------------------------------
        */

        $pendingPosts = Post::where(
            'moderation_status',
            'pending'
        )->count();

        $verifiedPosts = Post::where(
            'moderation_status',
            'verified'
        )->count();

        $notVerifiedPosts = Post::where(
            'moderation_status',
            'not_verified'
        )->count();

        $fakePosts = Post::where(
            'moderation_status',
            'fake'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Return Review View
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.post.manage_post_review',
            compact(
                'posts',
                'pendingPosts',
                'verifiedPosts',
                'notVerifiedPosts',
                'fakePosts'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SEND POST NOTIFICATIONS
    |--------------------------------------------------------------------------
    |
    | Called when the administrator verifies a post.
    |
    */

    private function sendPostNotifications(Post $post): void
    {
        /*
        |--------------------------------------------------------------------------
        | Get all users except the post creator
        |--------------------------------------------------------------------------
        */

        $users = User::where(
            'id',
            '!=',
            $post->user_id
        )->get();


        /*
        |--------------------------------------------------------------------------
        | Send notification
        |--------------------------------------------------------------------------
        */

        foreach ($users as $user) {

            $user->notify(
                new NewContentNotification(
                    $post,
                    'post'
                )
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Also notify the post creator
        |--------------------------------------------------------------------------
        */

        $this->notifyPostCreator(
            $post,
            'Your post has been verified and published.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | NOTIFY POST CREATOR
    |--------------------------------------------------------------------------
    */

    private function notifyPostCreator(
        Post $post,
        string $message
    ): void {

        $author = User::find(
            $post->user_id
        );


        if (!$author) {

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | Send standard notification
        |--------------------------------------------------------------------------
        */

        $author->notify(
            new NewContentNotification(
                $post,
                'post'
            )
        );

    }
}