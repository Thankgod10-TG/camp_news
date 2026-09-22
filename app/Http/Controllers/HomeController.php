<?php

namespace App\Http\Controllers;

use App\Models\Admin\Announcement;
use App\Models\Category;
use App\Models\Admin\Event;
use App\Models\Post;
use App\Models\PostView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Latest Administrative Announcements
        |--------------------------------------------------------------------------
        */

        $latestAnnouncements = Announcement::with(['user', 'category'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'admin');
            })
            ->latest('created_at')
            ->take(2)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Latest Emergency & Priority Alert
        |--------------------------------------------------------------------------
        */

        $latestEmergency = Announcement::with(['user', 'category'])
            ->whereHas('category', function ($query) {
                $query->where('slug', 'emergency')
                    ->orWhere('name', 'Emergency');
            })
            ->where('status', 'published')
            ->where('is_published', true)
            ->latest('created_at')
            ->first();

        /*
|--------------------------------------------------------------------------
| Hero Emergency Alerts
|--------------------------------------------------------------------------
*/


        $emergencyAlerts = Announcement::with(['user', 'category'])
            ->whereHas('category', function ($query) {
                $query->where('slug', 'emergency')
                    ->orWhere('name', 'Emergency');
            })
            ->where('status', 'published')
            ->where('is_published', true)
            ->get();

        $emergencyPosts = Post::with(['user', 'category'])
            ->whereHas('category', function ($query) {
                $query->where('slug', 'emergency')
                    ->orWhere('name', 'Emergency');
            })
            ->where('status', 'published')
            ->where('is_published', true)
            ->get();

        $emergencyAlerts = $emergencyAlerts
            ->concat($emergencyPosts)
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        $categories = Category::whereIn('type', ['announcement', 'event'])
            ->where('is_active', true)
            ->where('name', '!=', 'Administrative')
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Tickers Events
        |--------------------------------------------------------------------------
        */
        $tickerEvents = Event::where('event_date', '>=', now()->toDateString())
            ->where('is_published', true)
            ->where('status', 'approved')
            ->orderBy('event_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->take(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Upcoming Campus Events
        |--------------------------------------------------------------------------
        */

        $upcomingEvents = Event::with(['user', 'category'])
            ->where('is_published', true)
            ->whereIn('status', ['approved', 'published'])
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date', 'asc')
            ->take(6)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Campus News & Information
        |--------------------------------------------------------------------------
        */

        $campusPosts = Post::with(['user', 'category'])
            ->whereIn('status', ['pending', 'published'])
            ->latest('created_at')
            ->take(5)
            ->get();

        $recentPosts = Post::with(['user', 'category'])
            ->whereIn('status', ['published'])
            ->latest('created_at')
            ->take(5)
            ->get();
        $weather = null;

        try {

            $response = Http::timeout(10)->get(
                'https://api.open-meteo.com/v1/forecast',
                [
                    'latitude' => 9.0765,
                    'longitude' => 7.3986,

                    'current' => implode(',', [
                        'temperature_2m',
                        'relative_humidity_2m',
                        'wind_speed_10m',
                        'weather_code',
                    ]),

                    'daily' => implode(',', [
                        'temperature_2m_max',
                        'temperature_2m_min',
                    ]),

                    'timezone' => 'Africa/Lagos',

                    'forecast_days' => 1,
                ]
            );

            if ($response->successful()) {

                $data = $response->json();

                $weather = [
                    'temperature' => round(
                        $data['current']['temperature_2m']
                    ),

                    'humidity' => round(
                        $data['current']['relative_humidity_2m']
                    ),

                    'wind' => round(
                        $data['current']['wind_speed_10m']
                    ),

                    'high' => round(
                        $data['daily']['temperature_2m_max'][0]
                    ),

                    'low' => round(
                        $data['daily']['temperature_2m_min'][0]
                    ),

                    'description' => $this->weatherDescription(
                        $data['current']['weather_code']
                    ),

                    'icon' => $this->weatherIcon(
                        $data['current']['weather_code']
                    ),
                ];
            }

        } catch (\Exception $e) {

            $weather = null;
        }

        return view('dashboard', compact(
            'emergencyAlerts',
            'latestAnnouncements',
            'latestEmergency',
            'tickerEvents',
            'categories',
            'upcomingEvents',
            'campusPosts',
            'recentPosts',
            'weather'
        ));


    }


    private function weatherDescription($code)
    {
        return match (true) {

            $code === 0 =>
                'Clear sky',

            in_array($code, [1, 2, 3]) =>
                'Partly cloudy',

            in_array($code, [45, 48]) =>
                'Foggy',

            in_array($code, [51, 53, 55, 56, 57]) =>
                'Drizzle',

            in_array($code, [61, 63, 65, 66, 67]) =>
                'Rainy',

            in_array($code, [71, 73, 75, 77]) =>
                'Snowy',

            in_array($code, [80, 81, 82]) =>
                'Rain showers',

            in_array($code, [85, 86]) =>
                'Snow showers',

            in_array($code, [95, 96, 99]) =>
                'Thunderstorm',

            default =>
                'Cloudy',
        };
    }

    private function weatherIcon($code)
    {
        return match (true) {

            $code === 0 =>
                'ti-sun',

            in_array($code, [1, 2, 3]) =>
                'ti-cloud-sun',

            in_array($code, [45, 48]) =>
                'ti-cloud',

            in_array($code, [51, 53, 55, 56, 57]) =>
                'ti-cloud-rain',

            in_array($code, [61, 63, 65, 66, 67]) =>
                'ti-cloud-rain',

            in_array($code, [80, 81, 82]) =>
                'ti-cloud-rain',

            in_array($code, [95, 96, 99]) =>
                'ti-cloud-storm',

            default =>
                'ti-cloud',
        };
    }
    public function announcements()
    {
        $announcements = Announcement::with(['user', 'category'])
            ->where('status', 'published')
            ->where('is_published', true)
            ->latest('created_at')
            ->paginate(10);
        $categories = Category::all();

        return view('home.announcement.index', compact('announcements', 'categories'));
    }

    public function announcement($slug)
    {
        $announcement = Announcement::with(['user', 'category'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where('is_published', true)
            ->firstOrFail();

        $recentAnnouncements = Announcement::with(['user', 'category'])
            ->where('status', 'published')
            ->where('is_published', true)
            ->where('id', '!=', $announcement->id)
            ->latest('created_at')
            ->take(5)
            ->get();

        $categories = Category::all();

        return view(
            'home.announcement.announcement',
            compact('announcement', 'recentAnnouncements', 'categories')
        );
    }

    public function events()
    {
        $events = Event::with(['user', 'category'])
            ->where('status', 'approved')
            ->where('is_published', true)
            ->orderBy('event_date', 'asc')
            ->paginate(10);

        $categories = Category::all();


        return view('home.event.index', compact('events', 'categories'));
    }

    public function event_details($slug)
    {
        $event = Event::with(['user', 'category'])
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->where('is_published', true)
            ->firstOrFail();

        $recentEvents = Event::with(['user', 'category'])
            ->where('status', 'approved')
            ->where('is_published', true)
            ->where('id', '!=', $event->id)
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->take(5)
            ->get();

        return view('home.event.event', compact(
            'event',
            'recentEvents'
        ));
    }

    public function posts()
    {
        $posts = Post::with(['user', 'category'])
            ->whereIn('status', ['pending', 'published'])
            ->latest('created_at')
            ->paginate(10);

        $categories = Category::where('type', 'announcement')
            ->where('is_active', true)
            ->where('name', '!=', 'Administrative')
            ->orderBy('name')
            ->get();


        return view('home.post.index', compact('posts', 'categories'));
    }

    public function post()
    {
        $categories = Category::where('type', 'announcement')
            ->where('is_active', true)
            ->where('name', '!=', 'Administrative')
            ->orderBy('name')
            ->get();

        return view(
            'home.post.announcement',
            compact('categories')
        );
    }

    public function post_details($slug)
    {
        $post = Post::with(['user', 'category'])
            ->where('slug', $slug)
            ->whereIn('status', ['pending', 'published'])
            ->firstOrFail();

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Count unique user view
        |--------------------------------------------------------------------------
        */

        $alreadyViewed = PostView::where('user_id', $user->id)
            ->where('post_id', $post->id)
            ->exists();

        if (!$alreadyViewed) {
            PostView::create([
                'user_id' => $user->id,
                'post_id' => $post->id,
            ]);

            $post->increment('views');
        }

        /*
        |--------------------------------------------------------------------------
        | Recent Posts
        |--------------------------------------------------------------------------
        */

        $recentPosts = Post::with(['user', 'category'])
            ->whereIn('status', ['pending', 'published'])
            ->where('id', '!=', $post->id)
            ->latest('created_at')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        $categories = Category::where('type', 'announcement')
            ->where('is_active', true)
            ->where('name', '!=', 'Administrative')
            ->orderBy('name')
            ->get();


        return view('home.post.post_details', compact(
            'post',
            'recentPosts',
            'categories'
        ));
    }

    public function profile()
    {
        $user = auth()->user();
        $user->loadCount('posts');
        $categories = Category::all();

        return view('home.profile.index', compact('user', 'categories'));
    }
}