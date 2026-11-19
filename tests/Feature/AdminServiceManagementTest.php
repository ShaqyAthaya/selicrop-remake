<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_service_and_public_page_displays_it(): void
    {
        $admin = Admin::create(['name' => 'Admin', 'username' => 'seli-admin', 'password' => Hash::make('correct-password')]);

        $this->actingAs($admin, 'admin')->post(route('admin.services.store'), [
            'name' => 'Integrasi Sistem', 'slug' => 'integrasi-sistem', 'description' => 'Menghubungkan sistem bisnis.', 'details' => 'Implementasi terukur.', 'action' => 'publish',
        ])->assertRedirect(route('admin.services.index'));

        $this->get('/services')->assertOk()->assertSee('Integrasi Sistem');
        $this->get('/services/item/integrasi-sistem')->assertOk()->assertSee('Implementasi terukur.');
        $this->assertDatabaseHas('services', ['slug' => 'integrasi-sistem', 'admin_id' => $admin->id, 'is_visible' => true]);
    }

    public function test_archived_service_can_be_restored(): void
    {
        $admin = Admin::create(['name' => 'Admin', 'username' => 'seli-admin', 'password' => Hash::make('correct-password')]);
        $service = Service::factory()->create();

        $this->actingAs($admin, 'admin')->delete(route('admin.services.destroy', $service->slug))->assertRedirect(route('admin.services.index'));
        $this->post(route('admin.services.restore', $service->slug))->assertRedirect(route('admin.services.index'));
        $this->assertNotSoftDeleted($service);
    }
}
