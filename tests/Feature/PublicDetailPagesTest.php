<?php

namespace Tests\Feature;

use App\Models\PortfolioProject;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicDetailPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_service_detail_uses_the_shared_public_shell(): void
    {
        $service = Service::factory()->create([
            'name' => 'Pengembangan Website',
            'slug' => 'pengembangan-website-test',
            'is_visible' => true,
        ]);

        $this->get('/services/item/'.$service->slug)
            ->assertOk()
            ->assertSee('/seli/css/cosmic-system.css', false)
            ->assertSee('id="mainHeader"', false)
            ->assertSee('Pengembangan Website')
            ->assertSee('Kembali ke layanan');
    }

    public function test_published_product_detail_uses_the_shared_public_shell(): void
    {
        $product = Product::factory()->create([
            'name' => 'Kasir Cloud',
            'slug' => 'kasir-cloud-test',
            'is_visible' => true,
        ]);

        $this->get('/products/item/'.$product->slug)
            ->assertOk()
            ->assertSee('/seli/css/cosmic-system.css', false)
            ->assertSee('id="mainHeader"', false)
            ->assertSee('Kasir Cloud')
            ->assertSee('Kembali ke produk');
    }

    public function test_published_portfolio_detail_uses_the_shared_public_shell(): void
    {
        $project = PortfolioProject::factory()->create([
            'name' => 'Portal Bisnis',
            'slug' => 'portal-bisnis-test',
            'is_visible' => true,
        ]);

        $this->get('/projects/item/'.$project->slug)
            ->assertOk()
            ->assertSee('/seli/css/cosmic-system.css', false)
            ->assertSee('id="mainHeader"', false)
            ->assertSee('Portal Bisnis')
            ->assertSee('Kembali ke referensi');
    }
}
