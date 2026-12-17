<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class BookPromotionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::findOrCreate('admin', 'web');
        Role::findOrCreate('author', 'web');
    }

    private function makeUser(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_newsletter_subscriber_is_saved(): void
    {
        $this->postJson('/api/newsletter', ['email' => 'reader@example.com'])
            ->assertSuccessful();

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
        ]);
    }

    public function test_newsletter_email_is_validated(): void
    {
        $this->postJson('/api/newsletter', ['email' => 'not-an-email'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_contact_inquiry_is_saved(): void
    {
        $this->postJson('/api/contact', [
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'message' => 'Hello there',
        ])->assertSuccessful();

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'jane@example.com',
        ]);
    }

    public function test_author_can_create_a_book(): void
    {
        $author = $this->makeUser('author');
        Sanctum::actingAs($author);

        $this->postJson('/api/author/books', [
            'title' => 'My Book',
            'description' => 'A great read',
            'price' => 9.99,
        ])->assertSuccessful();

        $this->assertDatabaseHas('books', [
            'title' => 'My Book',
            'user_id' => $author->id,
        ]);
    }

    public function test_author_cannot_access_admin_routes(): void
    {
        Sanctum::actingAs($this->makeUser('author'));

        $this->getJson('/api/admin/authors')->assertForbidden();
    }

    public function test_admin_can_view_authors_list(): void
    {
        Sanctum::actingAs($this->makeUser('admin'));

        $this->getJson('/api/admin/authors')->assertOk();
    }

    public function test_author_cannot_delete_another_authors_book(): void
    {
        $owner = $this->makeUser('author');
        $other = $this->makeUser('author');

        $book = Book::create([
            'user_id' => $owner->id,
            'title' => 'Owner Book',
            'slug' => 'owner-book',
            'description' => 'Test description',
            'price' => 10,
        ]);

        Sanctum::actingAs($other);

        $this->deleteJson("/api/author/books/{$book->id}")->assertForbidden();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'deleted_at' => null,
        ]);
    }
}