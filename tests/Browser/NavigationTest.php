<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class NavigationTest extends DuskTestCase
{
    use DatabaseTruncation;

    public function test_desktop_nav_links_navigate_to_pages(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->resize(1280, 900)
                ->visitRoute('home')
                ->assertSee('Home')
                ->clickLink('Program')
                ->assertPathIs('/program')
                ->assertSee('Program Pendidikan')
                ->clickLink('Guru')
                ->assertPathIs('/guru')
                ->assertSee('Guru & Staf')
                ->clickLink('Galeri')
                ->assertPathIs('/galeri')
                ->assertSee('Galeri')
                ->clickLink('Berita')
                ->assertPathIs('/berita')
                ->assertSee('Berita & Pengumuman')
                ->clickLink('Kontak')
                ->assertPathIs('/kontak')
                ->assertSee('Kontak & Pendaftaran');
        });
    }

    public function test_mobile_nav_hamburger_can_open_and_navigate(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->resize(390, 844)
                ->visitRoute('home')
                ->assertPresent('@mobile-menu-button')
                ->click('@mobile-menu-button')
                ->assertVisible('@mobile-menu')
                ->clickLink('Kontak')
                ->assertPathIs('/kontak')
                ->assertSee('Kontak & Pendaftaran');
        });
    }
}
