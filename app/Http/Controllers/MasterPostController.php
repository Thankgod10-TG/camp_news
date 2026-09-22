<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostLike;
use App\Models\User;
use App\Notifications\NewContentNotification;
use Illuminate\Http\Request;

class MasterPostController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:100|min:5',
        'body' => 'required|string|max:5000|min:10',
        'category_id' => 'required|exists:categories,id',
        'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    try {

        $imagePath = null;

        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')
                ->store('posts', 'public');
        }

        $prefix = 'PST';

        $titlePart = strtoupper(
            substr(
                preg_replace('/[^A-Za-z]/', '', $request->title),
                0,
                3
            )
        );

        $lastPost = Post::latest('id')->first();

        $nextNumber = $lastPost
            ? $lastPost->id + 1
            : 1;

        $number = str_pad(
            $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );

        $slug = $prefix . $titlePart . $number;

        Post::create([

            'user_id' => auth()->id(),

            'title' => $request->title,

            'slug' => $slug,

            'body' => $request->body,

            'category_id' => $request->category_id,

            'featured_image' => $imagePath,

            // IMPORTANT
            'status' => 'pending',

            // Post is visible immediately
            'is_published' => true,

            // It has not been verified by admin yet
            'published_at' => now(),

        ]);

        return redirect()
            ->route('manage.post')
            ->with(
                'success',
                'Post submitted successfully. It is now visible and pending verification.'
            );

    } catch (\Exception $e) {

        return redirect()
            ->back()
            ->withInput()
            ->with('error', $e->getMessage());
    }
}


    /*
    |--------------------------------------------------------------------------
    | Manage Posts
    |--------------------------------------------------------------------------
    */

public function manage_post(Request $request)
{
    $query = Post::where('user_id', auth()->id())
        ->with('category')
        ->latest();

    /*
    |--------------------------------------------------------------------------
    | FILTER
    |--------------------------------------------------------------------------
    */

    if ($request->filled('status')) {

        switch ($request->status) {

            case 'published':

                $query->where('status', 'published')
                      ->where('is_published', true);

                break;


            case 'pending':

                $query->where('status', 'pending')
                      ->where('is_published', true);

                break;


            case 'unpublished':

                $query->where('is_published', false);

                break;


            case 'rejected':

                $query->where('status', 'rejected');

                break;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | POSTS
    |--------------------------------------------------------------------------
    */

    $posts = $query
        ->paginate(10)
        ->withQueryString();


    /*
    |--------------------------------------------------------------------------
    | POST COUNTS
    |--------------------------------------------------------------------------
    */

    // Verified & Published
    $publishedCount = Post::where('user_id', auth()->id())
        ->where('status', 'published')
        ->where('is_published', true)
        ->count();


    // Pending Verification
    $pendingCount = Post::where('user_id', auth()->id())
        ->where('status', 'pending')
        ->where('is_published', true)
        ->count();


    // Unpublished
    $unpublishedCount = Post::where('user_id', auth()->id())
        ->where('is_published', false)
        ->count();


    // Rejected
    $rejectedCount = Post::where('user_id', auth()->id())
        ->where('status', 'rejected')
        ->count();


    /*
    |--------------------------------------------------------------------------
    | CATEGORIES
    |--------------------------------------------------------------------------
    |
    | These are needed by the Create Post form/modal.
    |
    */

      $categories = Category::where('type', 'announcement')
            ->where('is_active', true)
            ->where('name', '!=', 'Administrative')
            ->orderBy('name', 'asc')
            ->get();


    /*
    |--------------------------------------------------------------------------
    | RETURN VIEW
    |--------------------------------------------------------------------------
    */

    return view('home.post.manage_post', compact(
        'posts',
        'publishedCount',
        'pendingCount',
        'unpublishedCount',
        'rejectedCount',
        'categories'
    ));
}

public function edit($id)
{
    $post = Post::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    return view('home.post.edit', compact('post'));
}

public function update(Request $request, $id)
{
    $post = Post::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $request->validate([
        'title' => 'required|string|min:5|max:100',
        'body' => 'required|string|min:10|max:5000',
        'category_id' => 'required|exists:categories,id',
        'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $post->title = $request->title;
    $post->body = $request->body;
    $post->category_id = $request->category_id;

    /*
     * If a rejected/published post is modified,
     * send it back for admin review.
     */
    if (
        $post->status === 'rejected' ||
        $post->status === 'published'
    ) {
        $post->status = 'pending';
        $post->is_published = false;
        $post->published_at = null;
    }

    if ($request->hasFile('featured_image')) {
        $post->featured_image = $request->file('featured_image')
            ->store('posts', 'public');
    }

    $post->save();

    return redirect()
        ->route('manage.post')
        ->with('success', 'Post updated and submitted for review.');
}

public function destroy($id)
{
    $post = Post::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $post->delete();

    return redirect()
        ->route('manage.post')
        ->with('success', 'Post deleted successfully.');
}

public function like(Post $post)
{
    $user = auth()->user();

    $existingLike = PostLike::where('user_id', $user->id)
        ->where('post_id', $post->id)
        ->first();

    if ($existingLike) {

        // Unlike
        $existingLike->delete();

        $post->decrement('likes');

        $liked = false;

    } else {

        // Like
        PostLike::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);

        $post->increment('likes');

        $liked = true;
    }

    return response()->json([
        'success' => true,
        'liked' => $liked,
        'likes' => $post->fresh()->likes,
    ]);
}
}