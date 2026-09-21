<?php

namespace App\Http\Controllers;

use App\Models\Admin\Announcement;
use App\Models\User;
use App\Notifications\NewContentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

        $titlePart = strtoupper(
            substr(
                preg_replace('/[^A-Za-z]/', '', $request->title),
                0,
                3
            )
        );

        $lastAnnouncement = Announcement::orderBy('id', 'desc')->first();

        $nextNumber = $lastAnnouncement
            ? $lastAnnouncement->id + 1
            : 1;

        $number = str_pad(
            $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );

        $slug = $prefix . $titlePart . $number;

        $announcement = Announcement::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $slug,
            'body' => $request->body,
            'image' => $imagePath,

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


    // =========================================================
    // UPDATE ANNOUNCEMENT
    // =========================================================

    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255|min:5',
            'body' => 'required|string|max:255|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $imagePath = $announcement->image;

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


    // =========================================================
    // CHANGE STATUS
    // =========================================================

    public function status($id, Request $request)
    {
        $request->validate([
            'status' => 'required|in:published,pending,rejected,draft'
        ]);

        $announcement = Announcement::findOrFail($id);

        $oldStatus = $announcement->status;

        /*
        |--------------------------------------------------------------------------
        | Publishing
        |--------------------------------------------------------------------------
        */

        if ($request->status === 'published') {

            $announcement->update([
                'status' => 'published',
                'is_published' => true,
                'published_at' => $announcement->published_at ?? now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Send notification only when it becomes published
            |--------------------------------------------------------------------------
            */

            if ($oldStatus !== 'published') {
                $this->sendAnnouncementNotifications($announcement);
            }

        } else {

            /*
            |--------------------------------------------------------------------------
            | Other statuses
            |--------------------------------------------------------------------------
            */

            $announcement->update([
                'status' => $request->status,
                'is_published' => false,
                'published_at' => null,
            ]);
        }

        return back()->with(
            'success',
            'Announcement status updated successfully.'
        );
    }


    // =========================================================
    // PUBLISH / UNPUBLISH
    // =========================================================

    public function publish($id)
    {
        $announcement = Announcement::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Current state
        |--------------------------------------------------------------------------
        */

        $wasPublished =
            $announcement->is_published &&
            $announcement->status === 'published';


        /*
        |--------------------------------------------------------------------------
        | If currently published → unpublish
        |--------------------------------------------------------------------------
        */

        if ($wasPublished) {

            $announcement->update([
                'is_published' => false,
                'status' => 'pending',
                'published_at' => null,
            ]);

            return back()->with(
                'success',
                'Announcement unpublished successfully.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Publish announcement
        |--------------------------------------------------------------------------
        */

        $announcement->update([
            'is_published' => true,
            'status' => 'published',
            'published_at' => now(),
        ]);


        /*
        |--------------------------------------------------------------------------
        | Send notifications
        |--------------------------------------------------------------------------
        */

        $this->sendAnnouncementNotifications($announcement);


        return back()->with(
            'success',
            'Announcement published successfully.'
        );
    }


    // =========================================================
    // SEND ANNOUNCEMENT NOTIFICATIONS
    // =========================================================

    private function sendAnnouncementNotifications($announcement)
    {
        /*
        |--------------------------------------------------------------------------
        | Get users
        |--------------------------------------------------------------------------
        |
        | For now we send the notification to all users except
        | the person who created the announcement.
        |
        */

        $users = User::where(
            'id',
            '!=',
            $announcement->user_id
        )->get();


        foreach ($users as $user) {

            $user->notify(
                new NewContentNotification(
                    $announcement,
                    'announcement'
                )
            );

        }
    }


    // =========================================================
    // DELETE
    // =========================================================

    public function delete($id)
    {
        $announcement = Announcement::findOrFail($id);

        $announcement->delete();

        return redirect()->back()
            ->with(
                'success',
                'Announcement deleted successfully'
            );
    }
}