<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Tag;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Project::count();

        $totalCategories = Category::count();

        $totalTags = Tag::count();

        $latestItems = Project::with('category')
            ->latest()
            ->latest('id')
            ->take(5)
            ->get();

        $unreadMessages = Contact::where('is_read', false)
            ->count();

        return view('post.dashboard', compact(
            'totalItems',
            'totalCategories',
            'totalTags',
            'latestItems',
            'unreadMessages'
        ));
    }
}