<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_successfully(): void
    {
        $project = Project::factory()->create([
            'status' => 'published',
            'is_featured' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($project->title);
    }

    public function test_items_page_lists_published_items(): void
    {
        $published = Project::factory()->create(['status' => 'published']);
        $draft = Project::factory()->create(['status' => 'draft']);

        $response = $this->get('/items');

        $response->assertOk();
        $response->assertSee($published->title);
        $response->assertDontSee($draft->title);
    }

    public function test_items_search_and_category_filter_work(): void
    {
        $web = Category::factory()->create(['name' => 'Web App', 'slug' => 'web-app']);
        $mobile = Category::factory()->create(['name' => 'Mobile App', 'slug' => 'mobile-app']);

        $match = Project::factory()->create([
            'title' => 'Portal Kampus Laravel',
            'category_id' => $web->id,
            'status' => 'published',
        ]);

        $other = Project::factory()->create([
            'title' => 'Aplikasi Kasir Android',
            'category_id' => $mobile->id,
            'status' => 'published',
        ]);

        $response = $this->get('/items?search=Laravel&category=web-app');

        $response->assertOk();
        $response->assertSee($match->title);
        $response->assertDontSee($other->title);
    }

    public function test_item_detail_opens_by_slug_and_draft_returns_404(): void
    {
        $published = Project::factory()->create([
            'status' => 'published',
            'project_url' => 'https://demo.example.com/portofolio',
        ]);
        $draft = Project::factory()->create(['status' => 'draft']);

        $this->get('/items/' . $published->slug)
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee('https://demo.example.com/portofolio');

        $this->get('/items/' . $draft->slug)->assertNotFound();
    }
}
