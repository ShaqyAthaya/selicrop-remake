<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product_with_price_and_publish_it(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.store'), [
                'name' => 'Sistem Stok Toko',
                'slug' => 'sistem-stok-toko',
                'description' => 'Kelola stok melalui satu aplikasi.',
                'category' => 'Aplikasi Web',
                'detail_url' => 'https://example.com/detail',
                'price' => '1250000.50',
                'action' => 'publish',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'slug' => 'sistem-stok-toko',
            'price' => '1250000.50',
            'is_visible' => true,
            'admin_id' => $admin->id,
        ]);

        $this->get('/products')->assertOk()->assertSee('Sistem Stok Toko');
    }

    public function test_product_prices_cannot_be_negative(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Harga Negatif',
                'slug' => 'harga-negatif',
                'description' => 'Tidak valid.',
                'price' => '-1',
                'action' => 'publish',
            ])
            ->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors('price');

        $this->assertDatabaseMissing('products', ['slug' => 'harga-negatif']);
    }

    public function test_product_archive_can_be_restored(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);
        $product = Product::factory()->create();

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.products.destroy', $product->slug))
            ->assertRedirect(route('admin.products.index'));

        $this->assertSoftDeleted($product);

        $this->post(route('admin.products.restore', $product->slug))
            ->assertRedirect(route('admin.products.index'));

        $this->assertNotSoftDeleted($product);
    }
}
