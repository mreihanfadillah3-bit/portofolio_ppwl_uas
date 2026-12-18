<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_items_returns_json_structure(): void
    {
        Project::factory()->create(['status' => 'published', 'title' => 'API Published Item']);
        Project::factory()->create(['status' => 'draft', 'title' => 'API Draft Item']);

        $response = $this->getJson('/api/items');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'data' => [
                    ['title', 'slug', 'short_description', 'project_date', 'project_url', 'thumbnail', 'category', 'tags'],
                ],
            ]);
    }

    public function test_api_item_detail_categories_and_tags_return_json(): void
    {
        $category = Category::factory()->create(['name' => 'REST API', 'slug' => 'rest-api']);
        $tag = Tag::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        $published = Project::factory()->create([
            'category_id' => $category->id,
            'status' => 'published',
        ]);
        $published->tags()->attach($tag);

        $draft = Project::factory()->create([
            'category_id' => $category->id,
            'status' => 'draft',
        ]);

        $this->getJson('/api/items/' . $published->slug)
            ->assertOk()
            ->assertJsonPath('data.title', $published->title);

        $this->getJson('/api/items/' . $draft->slug)->assertNotFound();

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonFragment(['name' => 'REST API']);

        $this->getJson('/api/tags')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Laravel']);
    }
}
