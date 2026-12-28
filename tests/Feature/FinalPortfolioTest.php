<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinalPortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function administrator(): User
    {
        return User::factory()->create([
            'is_admin' => true,
            'password' => Hash::make('TestPassword123!'),
        ]);
    }

    public function test_administrator_can_login(): void
    {
        $admin = $this->administrator();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'TestPassword123!',
        ])->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_login_has_generic_response(): void
    {
        $admin = $this->administrator();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'WrongPassword123',
        ])->assertRedirect(route('login.failed'));

        $this->post(route('login.store'), [
            'email' => 'missing@example.com',
            'password' => 'WrongPassword123',
        ])->assertRedirect(route('login.failed'));

        $this->post(route('login.store'), [
            'email' => '',
            'password' => '',
        ])->assertRedirect(route('login.failed'));

        $this->assertGuest();
    }

    public function test_regular_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
            'password' => Hash::make('TestPassword123!'),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'TestPassword123!',
        ])->assertRedirect(route('login.failed'));

        $this->assertGuest();
    }

    public function test_logout_preserves_language(): void
    {
        $admin = $this->administrator();

        $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('locale', 'ar');

        $this->assertGuest();

        $this->get(route('dashboard.index'))
            ->assertRedirect(route('login'));
    }

    public function test_language_can_be_changed(): void
    {
        $this->post(route('language.update'), [
            'locale' => 'ar',
            'return_to' => '/login',
        ])->assertSessionHas('locale', 'ar');

        $this->get(route('login.failed'))
            ->assertOk()
            ->assertSee('تعذر تسجيل الدخول');

        $this->post(route('language.update'), [
            'locale' => 'en',
            'return_to' => '/login',
        ])->assertSessionHas('locale', 'en');

        $this->get(route('login.failed'))
            ->assertOk()
            ->assertSee('Sign-in failed');
    }

    public function test_contact_message_can_be_submitted(): void
    {
        $this->post(route('portfolio.contact.store'), [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'subject' => 'Portfolio Test',
            'message' => 'This is a valid contact message.',
        ])->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'visitor@example.com',
            'subject' => 'Portfolio Test',
        ]);
    }

    public function test_invalid_contact_message_is_rejected(): void
    {
        $this->post(route('portfolio.contact.store'), [
            'email' => 'invalid-email',
            'message' => 'Hi',
        ])->assertSessionHasErrors([
            'name',
            'email',
            'subject',
            'message',
        ]);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_category_crud_operations(): void
    {
        $admin = $this->administrator();

        $this->actingAs($admin)
            ->post(route('dashboard.categories.store'), [
                'name' => 'Test Category',
                'slug' => 'test-category',
            ])->assertSessionHas('success');

        $category = Category::query()
            ->where('slug', 'test-category')
            ->firstOrFail();

        $this->put(
            route('dashboard.categories.update', $category),
            [
                'name' => 'Updated Category',
                'slug' => 'updated-category',
            ]
        )->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
        ]);

        $this->delete(
            route('dashboard.categories.destroy', $category)
        )->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_project_can_be_created_and_viewed(): void
    {
        $admin = $this->administrator();

        Storage::fake('public');

        $category = Category::create([
            'name' => 'Development',
            'slug' => 'development',
        ]);

        $this->actingAs($admin)
            ->post(route('dashboard.projects.store'), [
                'category_id' => $category->id,
                'title' => 'Test Project',
                'slug' => 'test-project',
                'summary' => 'Project summary.',
                'description' => 'Project description.',
                'is_featured' => 1,
            ])->assertSessionHas('success');

        $project = Project::query()
            ->where('slug', 'test-project')
            ->firstOrFail();

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'user_id' => $admin->id,
        ]);

        $this->get(
            route('portfolio.projects.show', $project->slug)
        )->assertOk()
            ->assertSee('Test Project');
    }

    public function test_invalid_image_upload_is_rejected(): void
    {
        $admin = $this->administrator();

        Storage::fake('public');

        $category = Category::create([
            'name' => 'Development',
            'slug' => 'development',
        ]);

        $this->actingAs($admin)
            ->post(route('dashboard.projects.store'), [
                'category_id' => $category->id,
                'title' => 'Invalid Image Project',
                'slug' => 'invalid-image-project',
                'summary' => 'Test summary.',
                'description' => 'Test description.',
                'is_featured' => 0,
                'thumbnail' => UploadedFile::fake()
                    ->create('document.pdf', 100, 'application/pdf'),
            ])->assertSessionHasErrors('thumbnail');

        $this->assertDatabaseMissing('projects', [
            'slug' => 'invalid-image-project',
        ]);
    }
}
