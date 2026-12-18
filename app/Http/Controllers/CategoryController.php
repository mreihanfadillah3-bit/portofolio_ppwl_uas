<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    // READ: Menampilkan daftar kategori
    public function index()
    {
        $categories = Category::withCount('projects')
            ->orderBy('name')
            ->paginate(10);

        return view(
            'post.categories.index',
            compact('categories')
        );
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('post.categories.create');
    }

    // CREATE: Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100|unique:categories,name',
        ]);

        $slug = $this->validateSlug($validated['name']);

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        $this->clearPublicCache();

        return redirect()
            ->route('post.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan form edit kategori
    public function edit(Category $category)
    {
        return view(
            'post.categories.edit',
            compact('category')
        );
    }

    // UPDATE: Memperbarui kategori
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('categories', 'name')
                    ->ignore($category->id),
            ],
        ]);

        $slug = $this->validateSlug(
            $validated['name'],
            $category
        );

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        $this->clearPublicCache();

        return redirect()
            ->route('post.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // DELETE: Menghapus kategori
    public function destroy(Category $category)
    {
        $category->delete();

        $this->clearPublicCache();

        return redirect()
            ->route('post.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    // Memastikan slug tidak kosong atau duplikat
    private function validateSlug(
        string $name,
        ?Category $category = null
    ): string {
        $slug = Str::slug($name);

        if ($slug === '') {
            throw ValidationException::withMessages([
                'name' => 'Nama kategori harus memiliki huruf atau angka.',
            ]);
        }

        $query = Category::where('slug', $slug);

        if ($category) {
            $query->where('id', '!=', $category->id);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'name' => 'Slug kategori sudah digunakan.',
            ]);
        }

        return $slug;
    }

    // Menghapus cache halaman publik
    private function clearPublicCache(): void
    {
        Cache::forget('portfolio.categories');

        Cache::forget('portfolio.featured');
    }
}