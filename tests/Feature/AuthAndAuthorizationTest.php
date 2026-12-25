<?php

namespace Tests\Feature;

use App\Models\Internship;
use App\Models\Partner;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_page_and_authenticated_user_can_logout(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('rahasia-admin'),
        ]);

        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Portal Admin');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'rahasia-admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post('/logout')->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $user = User::factory()->editor()->create([
            'password' => Hash::make('rahasia-editor'),
        ]);

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'password-salah',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->admin()->create([
            'password' => Hash::make('rahasia-admin'),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'password-salah',
            ])->assertStatus(302);
        }

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password-salah',
        ])->assertStatus(429)->assertSee('Terlalu banyak percobaan login');

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/pengguna')->assertRedirect('/login');
        $this->get('/admin/berita')->assertRedirect('/login');
    }

    public function test_admin_can_access_all_admin_modules(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $paths = [
            '/admin',
            '/admin/berita',
            '/admin/pengumuman',
            '/admin/mitra',
            '/admin/magang',
            '/admin/pengguna',
            '/admin/program-studi',
            '/admin/fasilitas',
            '/admin/hero-slider',
            '/admin/testimoni',
            '/admin/tautan-sistem',
            '/admin/sambutan-pimpinan',
            '/admin/visi-misi',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/admin/pengguna')
            ->assertSee('Manajemen Pengguna')
            ->assertSee($admin->email);
    }

    public function test_editor_can_manage_content_but_is_forbidden_from_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor);

        foreach (['/admin', '/admin/berita', '/admin/pengumuman', '/admin/mitra', '/admin/magang'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/admin/pengguna')->assertForbidden();

        foreach ([
            '/admin/program-studi',
            '/admin/fasilitas',
            '/admin/hero-slider',
            '/admin/testimoni',
            '/admin/tautan-sistem',
            '/admin/sambutan-pimpinan',
            '/admin/visi-misi',
        ] as $path) {
            $this->get($path)->assertForbidden();
        }
    }

    public function test_public_registration_route_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_factories_and_model_relations_work(): void
    {
        $partner = Partner::factory()->create();
        $internship = Internship::factory()->for($partner)->create();
        $post = Post::factory()->create();

        $this->assertTrue($partner->internships->contains($internship));
        $this->assertTrue($internship->partner->is($partner));
        $this->assertInstanceOf(User::class, $post->author);
    }
}
