<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase31Test extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_require_authentication(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.analytics'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_access_authorized_routes(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.analytics'))->assertOk();
    }

    public function test_contact_form_validates_and_stores_inquiry(): void
    {
        $this->post(route('contact.submit'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'subject' => 'Test subject',
            'message' => 'This is a valid test inquiry.',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'test@example.com',
            'subject' => 'Test subject',
        ]);
    }

    public function test_public_page_tracking_excludes_admin_routes(): void
    {
        $this->get('/')->assertOk();
        $this->get('/control-panel/login')->assertOk();

        $this->assertDatabaseHas('analytics_events', ['path' => '/']);
        $this->assertDatabaseMissing('analytics_events', ['path' => '/control-panel/login']);
    }

    public function test_sitemap_and_robots_are_public(): void
    {
        $this->get(route('sitemap'))->assertOk()->assertHeader('content-type', 'application/xml');
        $this->get(route('robots'))->assertOk()->assertSee('Disallow: /control-panel/');
    }

    public function test_unauthorized_user_cannot_manage_contacts(): void
    {
        $inquiry = ContactInquiry::create([
            'name' => 'Test',
            'email' => 'test@example.com',
            'subject' => 'Test',
            'message' => 'Test message',
        ]);

        $this->delete(route('admin.contacts.destroy', $inquiry))->assertRedirect(route('admin.login'));
        $this->assertDatabaseHas('contact_inquiries', ['id' => $inquiry->id]);
    }
}
