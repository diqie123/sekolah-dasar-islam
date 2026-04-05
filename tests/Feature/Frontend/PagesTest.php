<?php

namespace Tests\Feature\Frontend;

use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Post;
use App\Models\Program;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_hero_and_footer(): void
    {
        $response = $this->get(route('home', absolute: false));

        $response->assertOk();
        $response->assertViewIs('site.home');
        $response->assertSee("Mencetak Generasi Qur'ani", escape: false);
        $response->assertSee('Alamat');
        $response->assertSee('Jl. Pendidikan Islami No. 1');
    }

    public function test_profil_page_renders_breadcrumb_title_and_footer(): void
    {
        $response = $this->get(route('profil', absolute: false));

        $response->assertOk();
        $response->assertViewIs('site.profil');
        $response->assertSee('Tentang Kami');
        $response->assertSee('Home');
        $response->assertSee('/');
        $response->assertSee('Alamat');
    }

    public function test_program_page_displays_programs_from_database(): void
    {
        Program::factory()->create([
            'name' => "Tahfizh Al-Qur'an",
            'category' => "Qur'ani",
            'description' => 'Target hafalan bertahap.',
        ]);

        $response = $this->get(route('program', absolute: false));

        $response->assertOk();
        $response->assertViewIs('site.program');
        $response->assertSee('Program Pendidikan');
        $response->assertSee("Tahfizh Al-Qur'an");
        $response->assertSee("Qur'ani");
    }

    public function test_guru_page_displays_teachers_from_database(): void
    {
        Teacher::factory()->create([
            'name' => 'Ust. Ahmad',
            'position' => 'Guru Tahfizh',
        ]);

        $response = $this->get(route('guru', absolute: false));

        $response->assertOk();
        $response->assertViewIs('site.guru');
        $response->assertSee('Guru & Staf', escape: false);
        $response->assertSee('Ust. Ahmad');
        $response->assertSee('Guru Tahfizh');
    }

    public function test_galeri_index_displays_galleries_from_database(): void
    {
        $gallery = Gallery::factory()->create([
            'title' => 'Kegiatan Tahfizh',
            'category' => 'Kegiatan',
        ]);

        $response = $this->get(route('galeri', absolute: false));

        $response->assertOk();
        $response->assertViewIs('site.galeri');
        $response->assertSee('Galeri');
        $response->assertSee('Kegiatan Tahfizh');
        $response->assertSee(route('galeri.show', $gallery, absolute: false), escape: false);
    }

    public function test_galeri_show_renders_lightbox_and_images(): void
    {
        $gallery = Gallery::factory()->create(['title' => 'Galeri 1']);
        GalleryImage::factory()->create([
            'gallery_id' => $gallery->id,
            'image_path' => 'seed/galleries/test.jpg',
            'thumbnail_path' => null,
            'alt' => 'Kegiatan Kelas',
            'sort_order' => 1,
        ]);

        $response = $this->get(route('galeri.show', $gallery, absolute: false));

        $response->assertOk();
        $response->assertViewIs('site.galeri-show');
        $response->assertSee('id="sdiLightbox"', escape: false);
        $response->assertSee('data-lightbox-src', escape: false);
        $response->assertSee('Kegiatan Kelas');
    }

    public function test_berita_index_paginates_and_displays_posts(): void
    {
        foreach (range(1, 12) as $i) {
            Post::factory()->create([
                'title' => "Berita {$i}",
                'slug' => "berita-{$i}",
                'content' => 'Konten',
                'status' => 'published',
                'published_at' => now()->addMinutes($i),
            ]);
        }

        $response = $this->get(route('berita', absolute: false));

        $response->assertOk();
        $response->assertViewIs('site.berita');
        $response->assertViewHas('posts', function ($posts) {
            return $posts->perPage() === 9 && $posts->total() === 12;
        });
        $response->assertSee('Berita & Pengumuman', escape: false);
        $response->assertSee('Berita 12');
    }

    public function test_berita_show_displays_post_content(): void
    {
        $post = Post::factory()->create([
            'title' => 'Berita Detail',
            'slug' => 'berita-detail',
            'content' => '<p>Konten <strong>berita</strong>.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get(route('berita.show', ['post' => $post->slug], absolute: false));

        $response->assertOk();
        $response->assertViewIs('site.berita-show');
        $response->assertSee('Berita Detail');
        $response->assertSee('Konten', escape: false);
        $response->assertSee('<strong>berita</strong>', escape: false);
        $response->assertSee('← Kembali', escape: false);
    }

    public function test_kontak_page_renders_forms_and_footer(): void
    {
        $response = $this->get(route('kontak', absolute: false));

        $response->assertOk();
        $response->assertViewIs('site.kontak');
        $response->assertSee('Form Kontak');
        $response->assertSee('Form Pendaftaran');
        $response->assertSee('info@sdislam.sch.id');
    }
}
