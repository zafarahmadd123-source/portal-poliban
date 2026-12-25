<?php

namespace App\Support;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Support\Str;

class PortalPresenter
{
    /**
     * @return array<string, mixed>
     */
    public static function post(Post $post): array
    {
        $content = Text::lines($post->content);

        return [
            'id' => $post->id,
            'slug' => $post->slug,
            'title' => $post->title,
            'type' => $post->type,
            'category' => $post->category ?: ($post->type === 'pengumuman' ? 'Pengumuman' : 'Berita'),
            'published_at' => DateFormat::long($post->published_at),
            'published_iso' => $post->published_at?->toDateString(),
            'excerpt' => $post->excerpt ?: Str::limit(implode(' ', $content), 160),
            'content' => $content,
            'author' => $post->author?->name ?: 'Humas Poliban',
            'image' => MediaStorage::url($post->image),
            'image_alt' => $post->title,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function announcement(Post $post): array
    {
        $icons = [
            'Akademik' => 'event_note',
            'Karier' => 'work',
            'Kemahasiswaan' => 'support_agent',
        ];

        $category = $post->category ?: 'Pengumuman';

        return [
            'id' => $post->id,
            'slug' => $post->slug,
            'title' => $post->title,
            'date' => DateFormat::long($post->published_at),
            'date_iso' => $post->published_at?->toDateString(),
            'category' => $category,
            'excerpt' => $post->excerpt ?: Str::limit(implode(' ', Text::lines($post->content)), 160),
            'icon' => $icons[$category] ?? 'campaign',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function studyProgram(StudyProgram $program): array
    {
        return [
            'id' => $program->id,
            'slug' => $program->slug,
            'name' => $program->name,
            'degree' => $program->degree,
            'department' => $program->department,
            'accreditation' => $program->accreditation ?: '-',
            'duration' => $program->duration ?: '-',
            'credits' => $program->credits ? $program->credits.' SKS' : '-',
            'summary' => $program->summary ?: Str::limit($program->description, 140),
            'description' => $program->description,
            'courses' => $program->courses ?? [],
            'careers' => $program->careers ?? [],
            'icon' => $program->icon ?: 'school',
            'icon_tone' => $program->icon_tone ?: 'primary',
            'image' => MediaStorage::url($program->image),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function facility(Facility $facility): array
    {
        return [
            'id' => $facility->id,
            'slug' => $facility->slug,
            'name' => $facility->name,
            'category' => $facility->category ?: 'Fasilitas',
            'description' => $facility->description,
            'capacity' => $facility->capacity ?: '-',
            'location' => $facility->location ?: '-',
            'icon' => $facility->icon ?: 'apartment',
            'image' => MediaStorage::url($facility->image),
            'image_alt' => $facility->name,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function heroSlide(HeroSlide $slide): array
    {
        return [
            'id' => $slide->id,
            'badge' => $slide->badge ?: 'Kampus Vokasi Unggulan',
            'title' => $slide->title,
            'description' => $slide->subtitle ?: '',
            'image' => MediaStorage::url($slide->image) ?: asset('images/hero_kampus_poliban.jpg'),
            'image_alt' => $slide->title,
            'primary_button' => [
                'label' => $slide->cta_label ?: 'Selengkapnya',
                'url' => $slide->cta_url ?: route('study-programs.index'),
            ],
            'secondary_button' => [
                'label' => $slide->secondary_cta_label ?: 'Tentang Poliban',
                'url' => $slide->secondary_cta_url ?: route('profile'),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function partner(Partner $partner): array
    {
        return [
            'id' => $partner->id,
            'name' => $partner->name,
            'slug' => $partner->slug,
            'industry' => $partner->industry,
            'website' => $partner->website,
            'description' => $partner->description ?: '',
            'logo' => MediaStorage::url($partner->logo),
            'is_active' => (bool) $partner->is_active,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function internship(Internship $internship): array
    {
        return [
            'id' => $internship->id,
            'title' => $internship->title,
            'slug' => $internship->slug,
            'location' => $internship->location,
            'duration' => $internship->duration,
            'deadline' => DateFormat::long($internship->deadline),
            'deadline_iso' => $internship->deadline?->toDateString(),
            'quota' => (int) $internship->quota,
            'status' => $internship->status,
            'description' => $internship->description,
            'requirements' => Text::lines($internship->requirements),
            'apply_url' => $internship->apply_url,
            'partner' => $internship->partner ? self::partner($internship->partner) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function testimonial(Testimonial $testimonial): array
    {
        return [
            'id' => $testimonial->id,
            'name' => $testimonial->name,
            'program' => $testimonial->program ?: '',
            'role' => $testimonial->role ?: '',
            'quote' => $testimonial->quote,
            'photo' => MediaStorage::url($testimonial->photo),
            'initials' => self::initials($testimonial->name),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function greeting(): array
    {
        $page = Page::query()
            ->where('slug', 'sambutan-pimpinan')
            ->where('is_published', true)
            ->first();

        return [
            'eyebrow' => 'Sambutan Pimpinan',
            'title' => $page?->title ?: 'Menyiapkan Tenaga Vokasi yang Adaptif terhadap Perubahan Industri',
            'paragraphs' => $page ? Text::lines($page->content) : [],
            'image' => MediaStorage::url($page?->image_path),
            'image_alt' => 'Foto Direktur Politeknik Negeri Banjarmasin',
            'director_name' => $page?->director_name,
            'director_title' => $page?->director_title,
            'signature' => $page?->director_title ?: 'Direktur Politeknik Negeri Banjarmasin',
            'institution' => 'Politeknik Negeri Banjarmasin',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function profile(): array
    {
        $pages = Page::query()
            ->whereIn('slug', ['visi', 'misi', 'profil'])
            ->where('is_published', true)
            ->get()
            ->keyBy('slug');

        return [
            'vision' => $pages->get('visi')?->content ?: '',
            'missions' => Text::lines($pages->get('misi')?->content),
            'overview' => Text::lines($pages->get('profil')?->content),
            'quickFacts' => [
                ['label' => 'Nama Institusi', 'value' => 'Politeknik Negeri Banjarmasin'],
                ['label' => 'Alamat', 'value' => 'Jl. Brigjen H. Hasan Basri, Kayu Tangi, Banjarmasin 70123'],
                ['label' => 'Jenjang Program', 'value' => 'D3 dan D4 Terapan'],
                ['label' => 'Fokus Institusi', 'value' => 'Pendidikan Vokasi & Kemitraan Industri'],
            ],
        ];
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function stats(): array
    {
        $programQuery = StudyProgram::query()->where('is_active', true);

        return [
            ['value' => (clone $programQuery)->distinct()->count('department').' Jurusan', 'label' => 'Rekayasa & Tata Niaga'],
            ['value' => (clone $programQuery)->count().' Prodi', 'label' => 'Jenjang D3 & D4 Terapan'],
            ['value' => Partner::query()->where('is_active', true)->count().' Mitra', 'label' => 'Industri & BUMN Nasional'],
            ['value' => Internship::query()->where('status', 'aktif')->count().' Lowongan', 'label' => 'Magang Aktif Tersedia'],
        ];
    }

    private static function initials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name)) ?: [];
        $words = array_values(array_filter($words, fn (string $word) => $word !== ''));

        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_substr($word, 0, 1);
        }

        return mb_strtoupper($initials ?: 'A');
    }
}
