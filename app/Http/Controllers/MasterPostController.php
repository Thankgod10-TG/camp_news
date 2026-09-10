<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class MasterPostController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100|min:5',
            'body' => 'required|string|max:200|min:10',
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

            $nextNumber = $lastPost ? $lastPost->id + 1 : 1;

            $number = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            $slug = $prefix . $titlePart . $number;

            Post::create([
                'user_id' => auth()->id(),
                'title' => $request->title,
                'slug' => $slug,
                'body' => $request->body,
                'category_id' => $request->category_id,
                'featured_image' => $imagePath,
                'is_published' => true,
            ]);

            return redirect()->back()->with('success','Post Submitted');

        } catch (\Exception $e) {

            return redirect()->back()
                ->withInput()
                ->with([
                    'error' => $e->getMessage(),
                ]);
        }
    }

    public function manage_post()
    {
        $posts = Post::where('user_id', auth()->id())->get();
        return view('home.post.manage_post', compact('posts'));
    }
}
