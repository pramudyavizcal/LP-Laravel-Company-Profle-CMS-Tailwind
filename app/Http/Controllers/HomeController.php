<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = \App\Models\Banner::active()->get();
        $services = \App\Models\Service::active()->take(6)->get();
        $posts = \App\Models\Post::published()->take(3)->get();

        return view('home', compact('banners', 'services', 'posts'));
    }
}
