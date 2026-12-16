<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectGalleryController extends Controller
{
    // Upload beberapa gambar galeri
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'images' => 'required|array|max:10',

            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',

            'caption' => 'nullable|string|max:255',
        ]);

        $nextOrder = (int) $project->images()
            ->reorder()
            ->max('sort_order') + 1;

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $project,
                $validated,
                &$nextOrder,
                &$uploadedPaths
            ) {
                foreach ($request->file('images') as $file) {

                    $path = $file->store(
                        'projects/gallery',
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gambar galeri gagal disimpan.'
                        );
                    }

                    $uploadedPaths[] = $path;

                    $project->images()->create([
                        'image' => $path,
                        'caption' => $validated['caption'] ?? null,
                        'sort_order' => $nextOrder++,
                    ]);
                }
            });

        } catch (\Throwable $e) {

            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        Cache::forget('portfolio.featured');

        return redirect()
            ->route('post.items.edit', $project)
            ->with('success', 'Gambar galeri berhasil diunggah.');
    }

    // Menghapus satu gambar galeri
    public function destroy(Project $project, ProjectImage $image)
    {
        // Memastikan gambar merupakan milik proyek terkait
        abort_unless(
            (string) $image->project_id === (string) $project->id,
            404
        );

        $path = $image->image;

        // Menghapus data gambar dari database
        $image->delete();

        // Menghapus file gambar dari storage
        Storage::disk('public')->delete($path);

        Cache::forget('portfolio.featured');

        return redirect()
            ->route('post.items.edit', $project)
            ->with('success', 'Gambar galeri berhasil dihapus.');
    }
}