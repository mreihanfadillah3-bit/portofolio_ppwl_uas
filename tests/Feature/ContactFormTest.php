<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_saves_and_dispatches_job(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => 'Rani Putri',
            'email' => 'rani@example.com',
            'subject' => 'Kolaborasi Proyek',
            'message' => 'Halo tim, saya ingin bertanya tentang layanan pembuatan web.',
        ]);

        $response->assertRedirect('/contact');
        $this->assertDatabaseHas('contacts', ['email' => 'rani@example.com']);
        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_invalid_contact_is_rejected(): void
    {
        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
    }
}
