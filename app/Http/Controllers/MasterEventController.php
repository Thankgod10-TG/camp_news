<?php

namespace App\Http\Controllers;

use App\Models\Admin\Event;
use App\Models\User;
use App\Notifications\NewContentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MasterEventController extends Controller
{
    // =========================================================
    // CREATE EVENT
    // =========================================================

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'location' => 'required|max:255|min:10',
            'max_attendees' => 'required|integer|min:2',
            'organizer' => 'required|max:255|min:10',
            'registration_deadline' => 'required|date|before:event_date',
            'event_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Handle image upload
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('events', 'public');
        }

        // Generate event slug
        $prefix = 'EVE';

        $titlePart = strtoupper(
            substr(
                preg_replace('/[^A-Za-z]/', '', $request->title),
                0,
                3
            )
        );

        $lastEvent = Event::orderBy('id', 'desc')->first();

        $nextNumber = $lastEvent
            ? $lastEvent->id + 1
            : 1;

        $number = str_pad(
            $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );

        $slug = $prefix . $titlePart . $number;

        Event::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'category_id' => $request->category_id,
            'slug' => $slug,
            'description' => $request->description,
            'image' => $imagePath,
            'location' => $request->location,
            'organizer' => $request->organizer,
            'max_attendees' => $request->max_attendees,
            'registration_deadline' => $request->registration_deadline,
            'event_link' => $request->event_link,
            'event_date' => $request->event_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,

            // Moderation flow
            'status' => 'pending',
            'is_published' => false,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Event submitted successfully');
    }


    // =========================================================
    // UPDATE EVENT
    // =========================================================

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'location' => 'required|max:255|min:10',
            'max_attendees' => 'required|integer|min:2',
            'organizer' => 'required|max:255|min:10',
            'event_date' => 'required|date',
            'registration_deadline' => 'required|date|before:event_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Keep existing image if no new image is uploaded
        |--------------------------------------------------------------------------
        */

        $imagePath = $event->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('events', 'public');
        }


        /*
        |--------------------------------------------------------------------------
        | Generate new slug
        |--------------------------------------------------------------------------
        */

        $prefix = 'EVE';

        $titlePart = strtoupper(
            substr(
                preg_replace('/[^A-Za-z]/', '', $request->title),
                0,
                3
            )
        );

        $lastEvent = Event::orderBy('id', 'desc')->first();

        $nextNumber = $lastEvent
            ? $lastEvent->id + 1
            : 1;

        $number = str_pad(
            $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );

        $slug = $prefix . $titlePart . $number;


        $event->update([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'slug' => $slug,
            'description' => $request->description,
            'image' => $imagePath,
            'location' => $request->location,
            'organizer' => $request->organizer,
            'max_attendees' => $request->max_attendees,
            'registration_deadline' => $request->registration_deadline,
            'event_link' => $request->event_link,
            'event_date' => $request->event_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Event updated successfully');
    }


    // =========================================================
    // CHANGE EVENT STATUS
    // =========================================================

public function status($id, Request $request)
{
    $request->validate([
        'status' => 'required|in:approved,pending,rejected,cancelled,draft'
    ]);

    $event = Event::findOrFail($id);

    $oldStatus = $event->status;

    /*
    |--------------------------------------------------------------------------
    | APPROVE EVENT
    |--------------------------------------------------------------------------
    | Once approved, the event is automatically published.
    */

    if ($request->status === 'approved') {

        $event->update([
            'status' => 'approved',
            'is_published' => true,
            'published_at' => $event->published_at ?? now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Send notification only when it becomes approved/published
        |--------------------------------------------------------------------------
        */

        if ($oldStatus !== 'approved') {

            $this->sendEventNotifications($event);

        }

        return back()->with(
            'success',
            'Event approved and published successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Other statuses
    |--------------------------------------------------------------------------
    */

    $event->update([
        'status' => $request->status,
        'is_published' => false,
        'published_at' => null,
    ]);

    return back()->with(
        'success',
        'Event status updated successfully.'
    );
}


    // =========================================================
    // PUBLISH / UNPUBLISH EVENT
    // =========================================================

   public function publish($id)
{
    $event = Event::findOrFail($id);

    if (!$event->is_published || $event->status !== 'approved') {

        $event->update([
            'status' => 'approved',
            'is_published' => true,
            'published_at' => $event->published_at ?? now(),
        ]);

        $this->sendEventNotifications($event);
    }

    return back()->with(
        'success',
        'Event approved and published successfully.'
    );
}


    // =========================================================
    // SEND EVENT NOTIFICATIONS
    // =========================================================

    private function sendEventNotifications($event)
    {
        /*
        |--------------------------------------------------------------------------
        | Get all users except the event creator
        |--------------------------------------------------------------------------
        */

        $users = User::where(
            'id',
            '!=',
            $event->user_id
        )->get();


        foreach ($users as $user) {

            $user->notify(
                new NewContentNotification(
                    $event,
                    'event'
                )
            );

        }
    }


    // =========================================================
    // DELETE EVENT
    // =========================================================

    public function delete($id)
    {
        $event = Event::findOrFail($id);

        $event->delete();

        return redirect()
            ->back()
            ->with(
                'success',
                'Event deleted successfully'
            );
    }
}