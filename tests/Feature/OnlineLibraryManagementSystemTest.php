<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OnlineLibraryManagementSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_register_works_and_assigns_member_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Member User',
            'email' => 'member@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect(route('catalogue.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'member@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole('Member'));
    }

    public function test_login_works_for_existing_user(): void
    {
        $member = User::create([
            'name' => 'Existing Member',
            'email' => 'existing@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $member->assignRole('Member');

        $response = $this->post('/login', [
            'email' => 'existing@example.com',
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('catalogue.index'));
        $this->assertAuthenticatedAs($member);
    }

    public function test_admin_can_create_librarian_account_from_interface(): void
    {
        $admin = User::where('email', 'admin@library.com')->firstOrFail();

        $response = $this->actingAs($admin)->post('/admin/librarians', [
            'name' => 'Library Staff',
            'email' => 'librarian@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect(route('admin.librarians.create'));

        $librarian = User::where('email', 'librarian@example.com')->firstOrFail();

        $this->assertTrue($librarian->hasRole('Librarian'));
    }

    public function test_admin_can_view_roles_and_permissions_page(): void
    {
        $admin = User::where('email', 'admin@library.com')->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin/roles-permissions');

        $response->assertOk();
        $response->assertSee('Admin');
        $response->assertSee('Librarian');
        $response->assertSee('Member');
        $response->assertSee('view roles and permissions');
    }

    public function test_admin_and_librarian_can_view_members_list_but_member_cannot(): void
    {
        $admin = User::where('email', 'admin@library.com')->firstOrFail();

        $librarian = User::create([
            'name' => 'Library Staff',
            'email' => 'staff@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $librarian->assignRole('Librarian');

        $member = User::create([
            'name' => 'Regular Member',
            'email' => 'regular@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $member->assignRole('Member');

        $this->actingAs($admin)->get('/members')->assertOk()->assertSee('Regular Member');
        $this->actingAs($librarian)->get('/members')->assertOk()->assertSee('Regular Member');
        $this->actingAs($member)->get('/members')->assertForbidden();
    }

    public function test_admin_and_librarian_can_manage_books_while_member_cannot(): void
    {
        $admin = User::where('email', 'admin@library.com')->firstOrFail();

        $librarian = User::create([
            'name' => 'Library Staff',
            'email' => 'staff2@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $librarian->assignRole('Librarian');

        $member = User::create([
            'name' => 'Regular Member',
            'email' => 'member2@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $member->assignRole('Member');

        $this->actingAs($admin)->post('/books', [
            'title' => 'Clean Code',
            'author' => 'Robert Martin',
            'isbn' => 'ISBN-1001',
            'copies' => 3,
        ])->assertRedirect(route('books.index'));

        $book = Book::where('isbn', 'ISBN-1001')->firstOrFail();

        $this->actingAs($librarian)->put('/books/'.$book->id, [
            'title' => 'Clean Code Updated',
            'author' => 'Robert Martin',
            'isbn' => 'ISBN-1001',
            'copies' => 4,
        ])->assertRedirect(route('books.index'));

        $book->refresh();
        $this->assertSame('Clean Code Updated', $book->title);
        $this->assertSame(4, $book->copies);

        $this->actingAs($member)->get('/books')->assertForbidden();

        $this->actingAs($admin)->delete('/books/'.$book->id)->assertRedirect(route('books.index'));
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_member_can_view_catalogue_and_guest_cannot_borrow(): void
    {
        $book = Book::create([
            'title' => 'Laravel Basics',
            'author' => 'Lecture Team',
            'isbn' => 'ISBN-2001',
            'copies' => 2,
        ]);

        $member = User::create([
            'name' => 'Catalogue Member',
            'email' => 'catalogue@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $member->assignRole('Member');

        $this->actingAs($member)->get('/catalogue')->assertOk()->assertSee('Laravel Basics');
        auth()->logout();
        $this->post('/borrowings', ['book_id' => $book->id])->assertRedirect('/login');
    }

    public function test_borrowing_requires_member_role_and_updates_copies_after_success(): void
    {
        $book = Book::create([
            'title' => 'Secure Web Systems',
            'author' => 'Security Team',
            'isbn' => 'ISBN-3001',
            'copies' => 1,
        ]);

        $member = User::create([
            'name' => 'Borrower',
            'email' => 'borrower@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $member->assignRole('Member');

        $admin = User::where('email', 'admin@library.com')->firstOrFail();

        $this->actingAs($admin)->post('/borrowings', ['book_id' => $book->id])->assertForbidden();
        $this->actingAs($admin)->get('/profile')->assertForbidden();

        $response = $this->actingAs($member)->post('/borrowings', [
            'book_id' => $book->id,
        ]);

        $response->assertRedirect(route('profile.index'));
        $this->assertDatabaseHas('borrowings', [
            'user_id' => $member->id,
            'book_id' => $book->id,
        ]);

        $book->refresh();
        $this->assertSame(0, $book->copies);

        $this->actingAs($member)->get('/profile')
            ->assertOk()
            ->assertSee('Secure Web Systems')
            ->assertSee('1 borrowed book(s)');
    }

    public function test_borrowing_out_of_stock_shows_exact_required_message(): void
    {
        $book = Book::create([
            'title' => 'Unavailable Book',
            'author' => 'Library Team',
            'isbn' => 'ISBN-4001',
            'copies' => 0,
        ]);

        $member = User::create([
            'name' => 'Borrow Attempt',
            'email' => 'attempt@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $member->assignRole('Member');

        $response = $this->actingAs($member)->from('/catalogue')->post('/borrowings', [
            'book_id' => $book->id,
        ]);

        $response->assertRedirect('/catalogue');
        $response->assertSessionHas('error', 'Book Currently Unavailable');

        $this->assertSame(0, Borrowing::count());
        $this->assertSame(0, $book->fresh()->copies);
    }

    public function test_direct_url_security_is_enforced_for_restricted_pages(): void
    {
        $librarian = User::create([
            'name' => 'Library Staff',
            'email' => 'staff3@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $librarian->assignRole('Librarian');

        $member = User::create([
            'name' => 'Protected Member',
            'email' => 'protected@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $member->assignRole('Member');

        $this->get('/members')->assertRedirect('/login');
        $this->actingAs($member)->get('/admin/librarians/create')->assertForbidden();
        $this->actingAs($librarian)->get('/admin/roles-permissions')->assertForbidden();
    }
}
