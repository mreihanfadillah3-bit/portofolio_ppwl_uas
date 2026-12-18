<?php

   namespace App\Http\Controllers;

   use App\Models\Category;
   use App\Models\Project;
   use App\Models\Tag;
   use App\Support\PortfolioCache;
   use Illuminate\Http\Request;
   use Illuminate\Support\Facades\Cache;

   class PortfolioController extends Controller
   {
       public function home()
       {
           $featured = Cache::remember(PortfolioCache::FEATURED, 1800, function () {
               return Project::with('category')
                   ->published()
                   ->where('is_featured', true)
                   ->latest()
                   ->latest('id')
                   ->take(6)
                   ->get();
           });

           $categories = Cache::remember(PortfolioCache::CATEGORIES, 3600, function () {
               return Category::withCount(['projects' => fn ($q) => $q->published()])
                   ->orderBy('name')
                   ->get();
           });

           return view('home', compact('featured', 'categories'));
       }

       public function index(Request $request)
       {
           $query = Project::with(['category', 'tags'])
               ->published()
               ->when($request->query('search'), fn ($q, $s) => $q->search($s))
               ->when($request->query('category'), fn ($q, $c) =>
                   $q->whereHas('category', fn ($w) => $w->where('slug', $c))
               )
               ->when($request->query('tag'), fn ($q, $t) =>
                   $q->whereHas('tags', fn ($w) => $w->where('slug', $t))
               )
               // Fitur Tambahan 1: Filter Rentang Tanggal berdasarkan project_date
               ->when($request->query('date_from'), fn ($q, $d) => $q->whereDate('project_date', '>=', $d))
               ->when($request->query('date_to'), fn ($q, $d) => $q->whereDate('project_date', '<=', $d));

           match ($request->query('sort', 'terbaru')) {
               'terlama' => $query->oldest(),
               'title' => $query->orderBy('title'),
               'tanggal' => $query->orderByDesc('project_date'),
               default => $query->latest(),
           };

           $projects = $query->orderByDesc('id')->paginate(9)->withQueryString();

           $categories = Cache::remember(PortfolioCache::CATEGORIES, 3600, function () {
               return Category::orderBy('name')->get();
           });

           $tags = Cache::remember(PortfolioCache::TAGS, 3600, function () {
               return Tag::orderBy('name')->get();
           });

           return view('portofolio.index', compact('projects', 'categories', 'tags'));
       }

       public function show(Project $project)
       {
           abort_if($project->status !== 'published', 404);

           $project->load(['category', 'tags', 'images']);

           return view('portofolio.detail', compact('project'));
       }
   }