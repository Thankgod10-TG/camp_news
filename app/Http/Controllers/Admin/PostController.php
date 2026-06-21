<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index(){
        return view('admin.post.manage');
    }

    public function review_manage(){
        return view('admin.post.manage_post_review');
    }
}
