<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_redirected_to_login_when_opening_post_items(): void
    {
        $this->get('/post/items')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_open_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/post/dashboard')
            ->assertOk()
            ->assertSee('Total Item');
    }

    public function test_non_admin_gets_403_on_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/post/items')
            ->assertForbidden();
    }

    public function test_admin_can_create_item_with_thumbnail(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();

        $response = $this->actingAs($admin)->post('/post/items', [
            'title' => 'Proyek Portofolio Baru',
            'category_id' => $category->id,
            'short_description' => 'Ringkasan proyek baru untuk test.',
            'description' => 'Deskripsi lengkap proyek portofolio baru lebih dari sepuluh karakter.',
            'status' => 'published',
            'project_date' => '2026-01-15',
            'project_url' => 'https://demo.example.com/baru',
            'tags' => [$tag->id],
            'thumbnail' => UploadedFile::fake()->image('cover.jpg'),
        ]);

        $response->assertRedirect('/post/items');
        $this->assertDatabaseHas('projects', ['title' => 'Proyek Portofolio Baru']);

        $project = Project::where('title', 'Proyek Portofolio Baru')->firstOrFail();
        $this->assertNotNull($project->thumbnail);
        Storage::disk('public')->assertExists($project->thumbnail);
    }
}
