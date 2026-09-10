<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $categories = Category::where('type', 'announcement')
            ->where('is_active', true)
            ->get();
        return view('dashboard', compact("categories"));
    }
    public function announcement(){
            $categories = Category::where('type', 'announcement')
            ->where('is_active', true)
            ->get();
        return view('home.announcement.announcement', compact("categories"));
    }
}
