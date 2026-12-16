<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Tag;

class StatisticsController extends Controller
{
    public function index()
    {
        // Statistik status proyek
        $totalPublished = Project::where(
            'status',
            'published'
        )->count();

        $totalDraft = Project::where(
            'status',
            'draft'
        )->count();

        // Statistik proyek berdasarkan kategori
        $categories = Category::withCount('projects')
            ->orderByDesc('projects_count')
            ->orderBy('name')
            ->get();

        // Statistik proyek berdasarkan tag
        $tags = Tag::withCount('projects')
            ->orderByDesc('projects_count')
            ->orderBy('name')
            ->get();

        // Statistik pesan masuk
        $totalContacts = Contact::count();

        $unreadContacts = Contact::where(
            'is_read',
            false
        )->count();

        $readContacts = Contact::where(
            'is_read',
            true
        )->count();

        // Mengirim data menuju view
        return view('post.statistics', compact(
            'totalPublished',
            'totalDraft',
            'categories',
            'tags',
            'totalContacts',
            'unreadContacts',
            'readContacts'
        ));
    }
}