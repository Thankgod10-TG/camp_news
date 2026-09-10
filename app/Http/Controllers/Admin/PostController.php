<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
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

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {

                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');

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
                $request->moderation_status
            );
        }


        $posts = $query->paginate(10)->withQueryString();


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


        return view('admin.post.manage', compact(
            'posts',
            'totalPosts',
            'pendingPosts',
            'verifiedPosts',
            'notVerifiedPosts',
            'fakePosts'
        ));
    }


    /**
     * Display a single post for administrator review.
     */
    public function show(Post $post): View
    {
        $post->load('user');

        return view('admin.post.show', compact('post'));
    }


    /**
     * Mark a post as verified.
     */
    public function verify(Post $post): RedirectResponse
    {
        $post->update([
            'moderation_status' => 'verified',
        ]);

        return back()->with(
            'success',
            'Post verified successfully.'
        );
    }


    /**
     * Mark a post as not verified.
     */
    public function notVerified(Post $post): RedirectResponse
    {
        $post->update([
            'moderation_status' => 'not_verified',
        ]);

        return back()->with(
            'success',
            'Post marked as not verified.'
        );
    }


    /**
     * Mark a post as fake.
     */
    public function markFake(Post $post): RedirectResponse
    {
        $post->update([
            'moderation_status' => 'fake',
        ]);

        return back()->with(
            'success',
            'Post has been marked as fake.'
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

    public function review_manage(Request $request): View
    {
    $query = Post::with('user');

    // Search
    if ($request->filled('search')) {
        $search = $request->input('search');

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('body', 'like', '%' . $search . '%');
        });
    }

    // Filter by moderation status
    if ($request->filled('status')) {
        $query->where(
            'moderation_status',
            $request->input('status')
        );
    }

    // Posts
    $posts = $query
        ->latest()
        ->paginate(15);

    // Statistics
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
}
