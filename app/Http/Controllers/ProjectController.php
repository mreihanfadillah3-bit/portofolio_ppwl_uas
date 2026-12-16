<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    // READ: Menampilkan daftar item
    public function index()
    {
        $projects = Project::with('category')
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('post.items.index', compact('projects'));
    }

    // Menampilkan form tambah item
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('post.items.create', compact(
            'categories',
            'tags'
        ));
    }

    // CREATE: Menyimpan item baru
    public function store(Request $request)
    {
        $validated = $this->validateProject($request);

        $tagIds = $validated['tags'] ?? [];

        unset(
            $validated['tags'],
            $validated['remove_thumbnail'],
            $validated['thumbnail']
        );

        $validated['is_featured'] = $request->boolean('is_featured');

        $newThumbnail = null;

        if ($request->hasFile('thumbnail')) {
            $newThumbnail = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');

            if (!$newThumbnail) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'thumbnail' => 'Thumbnail gagal disimpan.'
                    ]);
            }

            $validated['thumbnail'] = $newThumbnail;
        }

        try {
            DB::transaction(function () use ($validated, $tagIds) {
                $project = Project::create($validated);

                $project->tags()->attach($tagIds);
            });
        } catch (\Throwable $e) {
            if ($newThumbnail) {
                Storage::disk('public')->delete($newThumbnail);
            }

            throw $e;
        }

        $this->clearPublicCache();

        return redirect()
            ->route('post.items.index')
            ->with('success', 'Item portofolio berhasil ditambahkan.');
    }

    // Menampilkan form edit item
    public function edit(Project $project)
    {
        $project->load(['tags', 'images']);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('post.items.edit', compact(
            'project',
            'categories',
            'tags'
        ));
    }

    // UPDATE: Memperbarui item dan thumbnail
    public function update(Request $request, Project $project)
    {
        $validated = $this->validateProject($request);

        $tagIds = $validated['tags'] ?? [];
        $removeThumbnail = $request->boolean('remove_thumbnail');

        unset(
            $validated['tags'],
            $validated['remove_thumbnail'],
            $validated['thumbnail']
        );

        $validated['is_featured'] = $request->boolean('is_featured');

        $oldThumbnail = $project->thumbnail;
        $newThumbnail = null;

        // Upload thumbnail baru apabila tersedia
        if ($request->hasFile('thumbnail')) {
            $newThumbnail = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');

            if (!$newThumbnail) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'thumbnail' => 'Thumbnail gagal disimpan.'
                    ]);
            }

            $validated['thumbnail'] = $newThumbnail;
        } elseif ($removeThumbnail) {
            $validated['thumbnail'] = null;
        }

        try {
            DB::transaction(function () use ($project, $validated, $tagIds) {
                $project->update($validated);

                $project->tags()->sync($tagIds);
            });
        } catch (\Throwable $e) {
            if ($newThumbnail) {
                Storage::disk('public')->delete($newThumbnail);
            }

            throw $e;
        }

        // Hapus thumbnail lama setelah perubahan database berhasil
        if (($newThumbnail || $removeThumbnail) && $oldThumbnail) {
            Storage::disk('public')->delete($oldThumbnail);
        }

        $this->clearPublicCache();

        return redirect()
            ->route('post.items.edit', $project)
            ->with('success', 'Item portofolio berhasil diperbarui.');
    }

    // DELETE: Menghapus item dan gambar terkait
    public function destroy(Project $project)
    {
        $project->load('images');

        $thumbnail = $project->thumbnail;
        $galleryPaths = $project->images->pluck('image')->all();

        // Hapus data proyek dari database
        DB::transaction(function () use ($project) {
            $project->delete();
        });

        // Hapus file thumbnail
        if ($thumbnail) {
            Storage::disk('public')->delete($thumbnail);
        }

        // Hapus seluruh file galeri terkait
        foreach ($galleryPaths as $path) {
            Storage::disk('public')->delete($path);
        }

        $this->clearPublicCache();

        return redirect()
            ->route('post.items.index')
            ->with('success', 'Item dan file gambar terkait berhasil dihapus.');
    }

    // Validasi data proyek
    private function validateProject(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|min:5|max:200',

            'category_id' => 'required|exists:categories,id',

            'short_description' => 'nullable|string|max:255',

            'description' => 'required|string|min:10',

            'status' => 'required|in:draft,published',

            'project_date' => 'nullable|date',

            'project_url' => 'nullable|url|max:255',

            'repository_url' => 'nullable|url|max:255',

            'is_featured' => 'nullable|boolean',

            'tags' => 'nullable|array',

            'tags.*' => 'exists:tags,id',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'remove_thumbnail' => 'nullable|boolean',
        ]);
    }

    // Menghapus cache halaman publik
    private function clearPublicCache(): void
    {
        Cache::forget('portfolio.featured');

        Cache::forget('portfolio.categories');

        Cache::forget('portfolio.tags');
    }
}