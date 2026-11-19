<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSiteContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_company_and_home_content(): void
    {
        $admin = Admin::create(['name' => 'Admin', 'username' => 'seli-admin', 'password' => Hash::make('correct-password')]);
        $this->actingAs($admin, 'admin');

        $this->put(route('admin.site-content.update'), $this->validContent())->assertRedirect(route('admin.site-content.edit'));
        $this->get('/')->assertOk()->assertSee('Transformasi Digital Kami');
        $this->get('/about')->assertOk()->assertSee('Deskripsi perusahaan terbaru untuk SELICORP.');
        $this->get('/contact')->assertOk()->assertSee('Jl. Contoh Baru');
        $this->assertDatabaseHas('site_settings', ['key' => 'home_title', 'value' => 'Transformasi Digital Kami']);
    }

    /** @return array<string, mixed> */
    private function validContent(): array
    {
        $content = [
            'company_description' => 'Deskripsi perusahaan terbaru untuk SELICORP.', 'contact_address' => 'Jl. Contoh Baru, Yogyakarta',
            'contact_email' => 'admin@example.com', 'contact_phone' => '0274000000', 'working_hours' => 'Senin-Jumat, 08.00-17.00',
            'social_links' => ['instagram' => 'https://instagram.com/selicorp'], 'home_title' => 'Transformasi Digital Kami',
            'home_description' => 'Deskripsi beranda terbaru.', 'home_button_text' => 'Hubungi Tim', 'home_button_url' => '/contact',
            'home_services' => 'Website|Pengembangan website', 'home_advantages' => 'Berpengalaman|Tim berpengalaman',
            'home_faq' => 'Berapa lama?|Sesuai lingkup proyek',
        ];

        foreach (['home', 'blog', 'products', 'services', 'projects'] as $page) {
            $content['seo_'.$page.'_title'] = 'SEO '.$page;
            $content['seo_'.$page.'_description'] = 'Deskripsi SEO '.$page;
        }

        return $content;
    }
}
