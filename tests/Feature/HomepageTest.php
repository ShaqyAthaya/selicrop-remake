<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageTest extends TestCase
{
    public function test_homepage_displays_the_selicorp_homepage(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Jasa Pembuatan Website Profesional')
            ->assertSee('href="/about"', false)
            ->assertSee('/seli/images/website-hero.png', false);
    }

    public function test_main_pages_are_available(): void
    {
        foreach ([
            '/about' => 'Tentang Kami',
            '/services' => 'Layanan Kami',
            '/products' => 'Produk Kami',
            '/projects' => 'Referensi Website',
            '/blogs' => 'Semua',
            '/contact' => 'Kontak Kami',
            '/services/software-development' => 'Software Development',
            '/services/detail/landing-page' => 'Landing Page',
            '/products/aplikasi-kasir-pos-berbasis-cloud' => 'Aplikasi Kasir',
            '/blogs/pentingnya-website-responsif-di-tahun-ini' => 'Website Responsif',
        ] as $path => $content) {
            $this->get($path)->assertOk()->assertSee($content);
        }

        $this->get('/services/detail/not-a-service')->assertNotFound();
    }

    public function test_service_pages_link_to_each_other_and_load_their_stylesheets(): void
    {
        foreach ([
            '/services/software-development' => ['/services/web-programming', 'Software Development'],
            '/services/web-programming' => ['/services/software-development', 'Web Programming'],
        ] as $path => [$linkedService, $heading]) {
            $this->get($path)
                ->assertOk()
                ->assertSee($heading)
                ->assertSee('href="'.$linkedService.'"', false)
                ->assertSee('href="/services/web-programming"', false)
                ->assertSee('href="/seli/vendor/fontawesome/css/all.min.css"', false)
                ->assertSee('href="/seli/vendor/bootstrap/css/bootstrap.min.css"', false)
                ->assertSee('src="/seli/vendor/bootstrap/js/bootstrap.bundle.min.js"', false)
                ->assertDontSee('href="../services.html', false)
                ->assertDontSee('src="../images/', false);
        }
    }

    public function test_legacy_software_development_link_redirects_to_the_service_page(): void
    {
        $this->get('/services/detail/software-development')
            ->assertRedirect('/services/software-development');
    }

    public function test_fontawesome_font_assets_are_available(): void
    {
        $this->assertFileExists(public_path('seli/vendor/fontawesome/webfonts/fa-solid-900.woff2'));
        $this->assertFileExists(public_path('seli/vendor/fontawesome/webfonts/fa-brands-400.woff2'));
    }

    public function test_blog_search_form_submits_to_the_local_site(): void
    {
        $this->get('/blogs?search=responsive')
            ->assertOk()
            ->assertSee('name="search"', false)
            ->assertSee('value="responsive"', false)
            ->assertSee('/blogs', false);
    }

    public function test_blog_search_shows_an_empty_state_for_nonmatching_queries(): void
    {
        $this->get('/blogs?search=not-found')
            ->assertOk()
            ->assertSee('Tidak ada artikel yang cocok dengan pencarian Anda.')
            ->assertDontSee('Pentingnya Website Responsif di Tahun Ini');
    }
}
