<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageTest extends TestCase
{
    public function test_homepage_displays_the_selicorp_homepage(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Wujudkan Gagasan')
            ->assertSee('Digital')
            ->assertSee('Anda.')
            ->assertSee('hero-text-centered', false)
            ->assertDontSee('hero-orbit-scene', false)
            ->assertSee('PT Semanggi Lentera Indonesia menyediakan pengembangan website')
            ->assertSee('href="/about"', false)
            ->assertSee('href="/contact"', false)
            ->assertDontSee('5.0 Rating')
            ->assertDontSee('100% Klien Puas')
            ->assertDontSee('Proyek Selesai')
            ->assertDontSee('https://wa.me/1234567890', false)
            ->assertDontSee('/seli/images/website-hero.png', false)
            ->assertSee('Mulai Proyek')
            ->assertSee('Lihat Layanan');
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

    public function test_public_pages_load_the_shared_seli_visual_system(): void
    {
        foreach ([
            '/',
            '/about',
            '/services',
            '/services/software-development',
            '/services/web-programming',
            '/services/detail/company-profile',
            '/services/detail/landing-page',
            '/services/detail/custom-development',
            '/services/detail/redesain-website',
            '/services/detail/perbaikan-website',
            '/products',
            '/products/aplikasi-kasir-pos-berbasis-cloud',
            '/products/cat-mobile-app',
            '/projects',
            '/blogs',
            '/blogs/pentingnya-website-responsif-di-tahun-ini',
            '/contact',
        ] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('/seli/css/cosmic-system.css', false);
        }
    }

    public function test_shared_navigation_keeps_the_responsive_menu_and_existing_routes(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="mainHeader"', false)
            ->assertSee('id="mainNav"', false)
            ->assertSee('data-bs-toggle="collapse"', false)
            ->assertSee('aria-expanded="false"', false)
            ->assertSee('href="/services"', false)
            ->assertSee('href="/products"', false)
            ->assertSee('href="/projects"', false)
            ->assertSee('href="/contact"', false);
    }

    public function test_services_page_keeps_its_published_heading_and_uses_a_quieter_catalog_surface(): void
    {
        $this->get('/services')
            ->assertOk()
            ->assertSee('Solusi Digital')
            ->assertSee('var(--midnight)', false)
            ->assertSee('Lihat Rincian');
    }

    public function test_contact_page_does_not_present_the_unverified_placeholder_number(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('selicorp@selicorp.com')
            ->assertDontSee('1234567890')
            ->assertDontSee('tel:+1234567890');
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

    public function test_service_detail_dropdown_links_use_registered_laravel_routes(): void
    {
        foreach ([
            '/services/software-development',
            '/services/web-programming',
        ] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('href="/services/detail/company-profile"', false)
                ->assertSee('href="/services/detail/landing-page"', false)
                ->assertSee('href="/services/detail/custom-development"', false)
                ->assertSee('href="/services/detail/redesain-website"', false)
                ->assertSee('href="/services/detail/perbaikan-website"', false)
                ->assertSee('href="/services/software-development"', false)
                ->assertDontSee('detail/software-development.html', false)
                ->assertDontSee('detail/company-profile.html', false);
        }

        foreach ([
            'company-profile',
            'landing-page',
            'custom-development',
            'redesain-website',
            'perbaikan-website',
        ] as $service) {
            $this->get('/services/detail/'.$service)->assertOk();
        }

        $this->get('/services/detail/software-development')
            ->assertRedirect('/services/software-development');

        $this->get('/services/software-development')->assertOk();
    }

    public function test_software_development_page_lists_its_services_and_consultation_action(): void
    {
        $response = $this->get('/services/software-development')->assertOk();

        foreach ([
            'mobile-app' => 'Aplikasi Mobile',
            'erp' => 'Sistem Enterprise (ERP)',
            'e-commerce' => 'E-Commerce &amp; Marketplace',
            'edutech' => 'Edutech &amp; LMS',
            'integrasi-api' => 'Integrasi API',
        ] as $sectionId => $heading) {
            $response
                ->assertSee('id="'.$sectionId.'"', false)
                ->assertSee($heading, false)
                ->assertSee('href="/services/software-development#'.$sectionId.'"', false);
        }

        $response
            ->assertSee('Konsultasi Kebutuhan')
            ->assertSee('href="/contact"', false);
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
