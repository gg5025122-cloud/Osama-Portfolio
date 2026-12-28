<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardFeatureTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = [
        'dashboard.index',
        'dashboard.profile.edit',
        'dashboard.projects.index',
        'dashboard.categories.index',
        'dashboard.skills.index',
        'dashboard.technologies.index',
        'dashboard.experiences.index',
        'dashboard.educations.index',
        'dashboard.certificates.index',
        'dashboard.social-links.index',
        'dashboard.messages.index',
        'dashboard.settings.index',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guest_cannot_access_dashboard_pages(): void
    {
        foreach (self::PAGES as $page) {
            $this->get(route($page))
                ->assertRedirect(route('login'));
        }
    }

    public function test_regular_user_cannot_access_dashboard_pages(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user);

        foreach (self::PAGES as $page) {
            $this->get(route($page))->assertForbidden();
        }
    }

    public function test_administrator_can_access_dashboard_pages(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $admin->profile()->create([
            'job_title' => 'Test Administrator',
            'bio' => 'Test profile biography.',
            'is_available_for_hire' => true,
        ]);

        $this->actingAs($admin);

        foreach (self::PAGES as $page) {
            $response = $this->get(route($page));

            $this->assertSame(
                200,
                $response->getStatusCode(),
                'Failed route: ' . $page .
                ' | Redirect: ' .
                ($response->headers->get('Location') ?? 'None')
            );
        }
    }

    public function test_administrator_can_update_settings(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put(route('dashboard.settings.update'), [
                'site_title' => 'Test Portfolio',
                'site_description' => 'Test description',
                'contact_email' => 'test@example.com',
                'footer_text' => 'All rights reserved.',
            ])
            ->assertRedirect(route('dashboard.settings.index'));

        $this->assertDatabaseHas('settings', [
            'key' => 'site_title',
            'value' => 'Test Portfolio',
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'contact_email',
            'value' => 'test@example.com',
        ]);
    }

    public function test_invalid_settings_are_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put(route('dashboard.settings.update'), [
                'site_title' => '',
                'contact_email' => 'invalid-email',
            ])
            ->assertSessionHasErrors([
                'site_title',
                'contact_email',
            ]);
    }

    public function test_administrator_can_manage_messages(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $message = ContactMessage::create([
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'subject' => 'Test Subject',
            'message' => 'Test message content.',
            'status' => ContactMessage::STATUS_NEW,
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard.messages.show', $message))
            ->assertOk()
            ->assertSee('Test Subject');

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'status' => ContactMessage::STATUS_NEW,
        ]);

        $this->patch(
            route('dashboard.messages.update', $message),
            ['status' => ContactMessage::STATUS_READ]
        )->assertRedirect(
            route('dashboard.messages.show', $message)
        );

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'status' => ContactMessage::STATUS_READ,
        ]);

        $this->delete(
            route('dashboard.messages.destroy', $message)
        )->assertRedirect(route('dashboard.messages.index'));

        $this->assertDatabaseMissing('contact_messages', [
            'id' => $message->id,
        ]);
    }

    public function test_invalid_message_status_is_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $message = ContactMessage::create([
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'subject' => 'Test Subject',
            'message' => 'Test content.',
            'status' => ContactMessage::STATUS_NEW,
        ]);

        $this->actingAs($admin)
            ->patch(
                route('dashboard.messages.update', $message),
                ['status' => 'invalid-status']
            )
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'status' => ContactMessage::STATUS_NEW,
        ]);
    }
}

