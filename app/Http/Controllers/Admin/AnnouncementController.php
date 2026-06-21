<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Announcement;
use App\Models\Category;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $categories = Category::where('type', 'announcement')
            ->where('is_active', true)
            ->get();
        return view('admin.announcement.create', compact('categories'));
    }

    public function manage_announcement()
    {
        $announcements = Announcement::with('category')->latest()->get();
        $categories = Category::where('type', 'announcement')
            ->where('is_active', true)
            ->get();
        ;

        return view('admin.announcement.manage', compact('announcements', 'categories'));
    }
}
