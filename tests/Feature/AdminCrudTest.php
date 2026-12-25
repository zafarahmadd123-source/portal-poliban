<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedPortal();
        $this->admin = User::query()->where('email', 'admin@portal.test')->firstOrFail();
        $this->editor = User::query()->where('email', 'editor@portal.test')->firstOrFail();
    }

    public function test_admin_can_open_all_create_and_edit_forms(): void
    {
        $this->actingAs($this->admin);

        $paths = [
            '/admin/berita/create',
            '/admin/pengumuman/create',
            '/admin/mitra/create',
            '/admin/magang/create',
            '/admin/hero-slider/create',
            '/admin/program-studi/create',
            '/admin/fasilitas/create',
            '/admin/testimoni/create',
            '/admin/tautan-sistem/create',
            '/admin/pengguna/create',
            route('admin.posts.edit', Post::query()->where('type', 'berita')->firstOrFail()),
            route('admin.announcements.edit', Post::query()->where('type', 'pengumuman')->firstOrFail()),
            route('admin.partners.edit', Partner::query()->firstOrFail()),
            route('admin.internships.edit', Internship::query()->firstOrFail()),
            route('admin.hero-slides.edit', HeroSlide::query()->firstOrFail()),
            route('admin.study-programs.edit', StudyProgram::query()->firstOrFail()),
            route('admin.facilities.edit', Facility::query()->firstOrFail()),
            route('admin.testimonials.edit', Testimonial::query()->firstOrFail()),
            route('admin.site-links.edit', SiteLink::query()->firstOrFail()),
            route('admin.users.edit', $this->editor),
            route('admin.greeting.edit'),
            route('admin.vision-mission.edit'),
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_admin_can_create_update_and_delete_posts_with_image_upload(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $this->actingAs($this->admin);

        $response = $this->post('/admin/berita', [
            'title' => 'Berita Uji Coba',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita uji coba.',
            'content' => "Paragraf pertama.\n\nParagraf kedua.",
            'published_at' => now()->format('Y-m-d\TH:i'),
            'image' => UploadedFile::fake()->image('cover.jpg'),
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $response->assertSessionHasNoErrors();

        $post = Post::query()->where('slug', 'berita-uji-coba')->firstOrFail();
        $this->assertSame('berita', $post->type);
        $this->assertSame($this->admin->id, $post->author_id);
        Storage::disk('public')->assertExists($post->image);

        $this->put("/admin/berita/{$post->id}", [
            'title' => 'Berita Uji Coba Diperbarui',
            'category' => 'Prestasi',
            'excerpt' => 'Ringkasan diperbarui.',
            'content' => 'Konten diperbarui.',
            'published_at' => now()->format('Y-m-d\TH:i'),
            'is_active' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertSame('Berita Uji Coba Diperbarui', $post->title);
        $this->assertSame('berita-uji-coba', $post->slug);

        $this->post('/admin/pengumuman', [
            'title' => 'Pengumuman Uji Coba',
            'content' => 'Isi pengumuman.',
            'published_at' => now()->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('posts', [
            'slug' => 'pengumuman-uji-coba',
            'type' => 'pengumuman',
        ]);

        $imagePath = $post->image;
        $this->delete("/admin/berita/{$post->id}")->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_admin_can_manage_partners_and_internships(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/mitra', [
            'name' => 'PT Mitra Uji Coba',
            'industry' => 'Teknologi Informasi',
            'website' => 'https://mitra.example.test',
            'description' => 'Mitra uji coba.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.partners.index'));

        $partner = Partner::query()->where('slug', 'pt-mitra-uji-coba')->firstOrFail();

        $this->put("/admin/mitra/{$partner->id}", [
            'name' => 'PT Mitra Uji Coba Diperbarui',
            'industry' => 'Teknologi Informasi',
            'website' => 'https://mitra.example.test',
            'description' => 'Deskripsi diperbarui.',
            'is_active' => '0',
        ])->assertRedirect(route('admin.partners.index'));

        $partner->refresh();
        $this->assertSame('PT Mitra Uji Coba Diperbarui', $partner->name);
        $this->assertFalse($partner->is_active);

        $this->post('/admin/magang', [
            'partner_id' => $partner->id,
            'title' => 'Magang Uji Coba',
            'location' => 'Banjarmasin',
            'duration' => '3 Bulan',
            'deadline' => now()->addMonth()->toDateString(),
            'quota' => 5,
            'description' => 'Deskripsi magang uji coba.',
            'requirements' => "Persyaratan satu\nPersyaratan dua",
            'apply_url' => 'https://mitra.example.test/karir',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.internships.index'));

        $internship = Internship::query()->where('slug', 'magang-uji-coba')->firstOrFail();
        $this->assertSame($partner->id, $internship->partner_id);

        $this->put("/admin/magang/{$internship->id}", [
            'partner_id' => $partner->id,
            'title' => 'Magang Uji Coba Diperbarui',
            'location' => 'Banjarbaru',
            'duration' => '4 Bulan',
            'deadline' => now()->addMonths(2)->toDateString(),
            'quota' => 8,
            'description' => 'Deskripsi diperbarui.',
            'requirements' => 'Persyaratan baru',
            'apply_url' => 'https://mitra.example.test/karir',
            'status' => 'ditutup',
        ])->assertRedirect(route('admin.internships.index'));

        $internship->refresh();
        $this->assertSame('Magang Uji Coba Diperbarui', $internship->title);
        $this->assertSame('ditutup', $internship->status);

        $this->delete("/admin/magang/{$internship->id}")->assertRedirect(route('admin.internships.index'));
        $this->assertDatabaseMissing('internships', ['id' => $internship->id]);
    }

    public function test_admin_can_manage_institutional_content(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $this->actingAs($this->admin);

        $this->post('/admin/hero-slider', [
            'badge' => 'Badge Uji',
            'title' => 'Slide Uji Coba',
            'subtitle' => 'Subtitle slide uji coba.',
            'image' => UploadedFile::fake()->image('slide.jpg'),
            'cta_label' => 'Lihat',
            'cta_url' => '/program-studi',
            'sort_order' => 5,
            'is_active' => '1',
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::query()->where('title', 'Slide Uji Coba')->firstOrFail();
        Storage::disk('public')->assertExists($slide->image);

        $this->put("/admin/hero-slider/{$slide->id}", [
            'badge' => 'Badge Diperbarui',
            'title' => 'Slide Uji Coba Diperbarui',
            'subtitle' => 'Subtitle diperbarui.',
            'sort_order' => 7,
            'is_active' => '0',
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide->refresh();
        $this->assertSame('Slide Uji Coba Diperbarui', $slide->title);
        $this->assertFalse($slide->is_active);

        $this->delete("/admin/hero-slider/{$slide->id}")->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);

        $this->post('/admin/program-studi', [
            'name' => 'D4 Program Uji Coba',
            'degree' => 'D4',
            'department' => 'Teknologi Informasi',
            'accreditation' => 'Baik',
            'duration' => '8 Semester',
            'credits' => 144,
            'summary' => 'Ringkasan program uji coba.',
            'description' => 'Deskripsi program uji coba.',
            'icon' => 'school',
            'icon_tone' => 'primary',
            'courses' => "Mata Kuliah A\nMata Kuliah B",
            'careers' => "Karier A\nKarier B",
            'is_active' => '1',
        ])->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::query()->where('slug', 'd4-program-uji-coba')->firstOrFail();
        $this->assertSame(['Mata Kuliah A', 'Mata Kuliah B'], $program->courses);
        $this->assertSame(['Karier A', 'Karier B'], $program->careers);

        $this->delete("/admin/program-studi/{$program->id}")->assertRedirect(route('admin.study-programs.index'));

        $this->post('/admin/fasilitas', [
            'name' => 'Fasilitas Uji Coba',
            'category' => 'Laboratorium',
            'description' => 'Deskripsi fasilitas uji coba.',
            'location' => 'Gedung Uji',
            'capacity' => '20 mahasiswa',
            'icon' => 'science',
            'is_active' => '1',
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('slug', 'fasilitas-uji-coba')->firstOrFail();
        $this->delete("/admin/fasilitas/{$facility->id}")->assertRedirect(route('admin.facilities.index'));

        $this->post('/admin/testimoni', [
            'name' => 'Alumni Uji Coba',
            'program' => 'Alumni D4 Teknik Informatika 2025',
            'role' => 'Software Engineer',
            'quote' => 'Kutipan testimoni uji coba.',
            'sort_order' => 9,
            'is_active' => '1',
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()->where('name', 'Alumni Uji Coba')->firstOrFail();
        $this->delete("/admin/testimoni/{$testimonial->id}")->assertRedirect(route('admin.testimonials.index'));

        $this->post('/admin/tautan-sistem', [
            'label' => 'Tautan Uji Coba',
            'url' => 'https://tautan.example.test',
            'icon' => 'link',
            'category' => 'Sistem Informasi',
            'sort_order' => 10,
            'is_active' => '1',
        ])->assertRedirect(route('admin.site-links.index'));

        $link = SiteLink::query()->where('label', 'Tautan Uji Coba')->firstOrFail();
        $this->delete("/admin/tautan-sistem/{$link->id}")->assertRedirect(route('admin.site-links.index'));

        $this->put('/admin/sambutan-pimpinan', [
            'title' => 'Sambutan Uji Coba',
            'content' => "Paragraf satu.\n\nParagraf dua.",
            'is_published' => '1',
        ])->assertRedirect(route('admin.greeting.edit'));

        $this->assertDatabaseHas('pages', [
            'slug' => 'sambutan-pimpinan',
            'title' => 'Sambutan Uji Coba',
        ]);

        $this->put('/admin/visi-misi', [
            'vision' => 'Visi uji coba.',
            'missions' => "Misi satu\nMisi dua",
            'overview' => 'Gambaran umum uji coba.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.vision-mission.edit'));

        $this->assertSame('Visi uji coba.', Page::query()->where('slug', 'visi')->value('content'));
    }

    public function test_admin_can_manage_users_and_cannot_delete_own_account(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/pengguna', [
            'name' => 'Pengguna Uji Coba',
            'email' => 'pengguna.uji@portal.test',
            'role' => 'editor',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'pengguna.uji@portal.test')->firstOrFail();

        $this->put("/admin/pengguna/{$user->id}", [
            'name' => 'Pengguna Uji Coba Diperbarui',
            'email' => 'pengguna.uji@portal.test',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Pengguna Uji Coba Diperbarui', $user->name);
        $this->assertSame('admin', $user->role);

        $this->delete("/admin/pengguna/{$user->id}")->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);

        $this->delete("/admin/pengguna/{$this->admin->id}")
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_editor_can_manage_content_but_cannot_access_admin_only_actions(): void
    {
        $this->actingAs($this->editor);

        $this->post('/admin/mitra', [
            'name' => 'PT Mitra Editor',
            'industry' => 'Manufaktur',
            'description' => 'Mitra yang dikelola editor.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.partners.index'));

        $this->assertDatabaseHas('partners', ['slug' => 'pt-mitra-editor']);

        $this->get('/admin/pengguna')->assertForbidden();
        $this->post('/admin/pengguna', [
            'name' => 'Tidak Boleh',
            'email' => 'tidak.boleh@portal.test',
            'role' => 'admin',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])->assertForbidden();

        $this->post('/admin/hero-slider', [
            'title' => 'Tidak Boleh',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertForbidden();

        $this->put('/admin/sambutan-pimpinan', [
            'title' => 'Tidak Boleh',
            'content' => 'Tidak boleh.',
            'is_published' => '1',
        ])->assertForbidden();
    }
}
