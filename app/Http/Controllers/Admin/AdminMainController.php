<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Post;
use App\Models\Admin\Announcement;
use App\Models\Admin\Event;

class AdminMainController extends Controller
{
    public function index()
{
    $totalUsers = User::count();
    $totalPosts = Post::count();
    $totalAnnouncements = Announcement::count();
    $totalEvents = Event::count();

    $recentUsers = User::latest()
        ->take(5)
        ->get();

    $recentPosts = Post::with('user')
        ->latest()
        ->take(5)
        ->get();

    $recentAnnouncements = Announcement::latest()
        ->take(5)
        ->get();

    $recentEvents = Event::latest()
        ->take(5)
        ->get();

    // Users registered during the last 7 days
    $userChartData = [];

    for ($i = 6; $i >= 0; $i--) {

        $date = now()->subDays($i);

        $userChartData[] = [
            'date' => $date->format('D'),
            'count' => User::whereDate(
                'created_at',
                $date->toDateString()
            )->count()
        ];
    }

    // Posts created during the last 7 days
    $postChartData = [];

    for ($i = 6; $i >= 0; $i--) {

        $date = now()->subDays($i);

        $postChartData[] = [
            'date' => $date->format('D'),
            'count' => Post::whereDate(
                'created_at',
                $date->toDateString()
            )->count()
        ];
    }

    return view('admin.admin', compact(
        'totalUsers',
        'totalPosts',
        'totalAnnouncements',
        'totalEvents',
        'recentUsers',
        'recentPosts',
        'recentAnnouncements',
        'recentEvents',
        'userChartData',
        'postChartData'
    ));
}
}
