<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FarrelAdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    // Membuat akun admin untuk pengujian
    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    // Membuat daftar route admin untuk diperiksa
    private function adminPages(): array
    {
        return [
            'post.dashboard',
            'post.items.index',
            'post.categories.index',
            'post.statistics',
        ];
    }

    // TEST 1: Guest harus diarahkan ke login
    public function test_guest_cannot_access_admin_pages(): void
    {
        foreach ($this->adminPages() as $page) {
            $this->get(route($page))
                ->assertRedirect(route('login'));
        }
    }

    // TEST 2: User biasa harus ditolak
    public function test_regular_user_cannot_access_admin_pages(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user);

        foreach ($this->adminPages() as $page) {
            $this->get(route($page))
                ->assertForbidden();
        }
    }

    // TEST 3: Admin dapat mengakses halaman admin
    public function test_admin_can_access_admin_pages(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin);

        foreach ($this->adminPages() as $page) {
            $this->get(route($page))
                ->assertOk();
        }
    }

    // TEST 4: Admin dapat melakukan CRUD kategori
    // sekaligus menghapus cache yang berkaitan
    public function test_admin_can_manage_categories(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin);

        Cache::put('portfolio.categories', 'old-cache', 600);

        Cache::put('portfolio.featured', 'old-featured', 600);

        // CREATE
        $this->post(route('post.categories.store'), [
            'name' => 'Testing Farrel Category',
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('post.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Testing Farrel Category',
            'slug' => 'testing-farrel-category',
        ]);

        $this->assertFalse(
            Cache::has('portfolio.categories')
        );

        $this->assertFalse(
            Cache::has('portfolio.featured')
        );

        $category = Category::where(
            'name',
            'Testing Farrel Category'
        )->firstOrFail();

        // UPDATE
        $this->put(
            route('post.categories.update', $category),
            [
                'name' => 'Testing Category Updated',
            ]
        )
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('post.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Testing Category Updated',
            'slug' => 'testing-category-updated',
        ]);

        // DELETE
        $this->delete(
            route('post.categories.destroy', $category)
        )->assertRedirect(route('post.categories.index'));

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    // TEST 5: Admin dapat menambah proyek dengan thumbnail
    public function test_admin_can_create_project_with_thumbnail(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin();

        $category = Category::create([
            'name' => 'Web Application',
            'slug' => 'web-application',
        ]);

        $thumbnail = UploadedFile::fake()
            ->image('thumbnail.jpg', 800, 600);

        $this->actingAs($admin);

        $this->post(route('post.items.store'), [
            'title' => 'Project Testing Farrel',
            'category_id' => $category->id,
            'short_description' => 'Project untuk automated testing',
            'description' => 'Deskripsi lengkap proyek testing Admin Panel.',
            'status' => 'published',
            'project_date' => '2026-12-17',
            'project_url' => 'https://example.com',
            'is_featured' => false,
            'thumbnail' => $thumbnail,
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('post.items.index'));

        $this->assertDatabaseHas('projects', [
            'title' => 'Project Testing Farrel',
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $project = Project::where(
            'title',
            'Project Testing Farrel'
        )->firstOrFail();

        $this->assertNotEmpty($project->thumbnail);

        Storage::disk('public')
            ->assertExists($project->thumbnail);
    }
}