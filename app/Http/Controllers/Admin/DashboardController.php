<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'banners' => \App\Models\Banner::count(),
            'services' => \App\Models\Service::count(),
            'posts' => \App\Models\Post::count(),
            'contacts' => \App\Models\Contact::count(),
            'unread_contacts' => \App\Models\Contact::unread()->count(),
        ];

        $latestContacts = \App\Models\Contact::latest()->take(5)->get();
        $popularPosts = \App\Models\Post::orderBy('views', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestContacts', 'popularPosts'));
    }
}
