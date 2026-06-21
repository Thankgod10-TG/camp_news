<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class EventController extends Controller
{
        public function index(){
        $categories = Category::where('type', 'event')
            ->where('is_active', true)
            ->get();
        return view('admin.event.create', compact("categories"));
    }

    public function manage_event(){
        $events = Event::with('category')->latest()->get();
        $categories = Category::where('type', 'event')
            ->where('is_active', true)
            ->get();
        ;
        return view('admin.event.manage', compact('events', 'categories'));
    }
}
