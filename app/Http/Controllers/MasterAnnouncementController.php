<?php

namespace App\Http\Controllers;

use App\Models\Admin\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Str;

class MasterAnnouncementController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|min:5',
            'body' => 'required|string|max:255|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Handle image upload
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('announcements', 'public');
        }

        $prefix = 'ANN';

        $titlePart = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $request->title), 0, 3));

        $lastAnnouncement = Announcement::orderBy('id', 'desc')->first();

        $nextNumber = $lastAnnouncement ? $lastAnnouncement->id + 1 : 1;

        $number = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $slug = $prefix . $titlePart . $number;

        $announcement = Announcement::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $slug,
            'body' => $request->body,
            'image' => $imagePath,

            // Default moderation flow
            'status' => 'pending',
            'is_published' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => 'Announcement submitted successfully',
                'data' => $announcement
            ], 201);
        }

        return redirect()->back()->with([
            'status' => true,
            'message' => 'Announcement submitted successfully'
        ]);
    }

    // Update
    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255|min:5',
            'body' => 'required|string|max:255|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Handle image upload
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('announcements', 'public');
        }

        $announcement->update([
            'title' => $request->title,
            'body' => $request->body,
            'category_id' => $request->category_id,
            'image' => $imagePath,
            'slug' => Str::slug($request->title . '-' . time()),
        ]);

        return redirect()->back()
            ->with('success', 'Announcement updated successfully');
    }
    public function status($id, Request $request)
    {
        $request->validate([
            'status' => 'required|in:published,pending,rejected,draft'
        ]);

        $announcement = Announcement::findOrFail($id);
        $announcement->update(['status' => $request->status]);

        return back()->with('success', 'Announcement status updated successfully.');
    }

    public function publish($id)
    {
        $announcement = Announcement::findOrFail($id);

        $announcement->update([
            'is_published' => !$announcement->is_published, // cleaner toggle
            'published_at' => !$announcement->is_published ? now() : null,
        ]);

        return back()->with('success', 'Announcement publish updated successfully.');
    }

    public function delete($id)
    {
        $Announcement_info = Announcement::findOrFail($id);

        $Announcement_info->delete();

        return redirect()->back()->with('success', 'Announcement deleted successfully');


    }

}