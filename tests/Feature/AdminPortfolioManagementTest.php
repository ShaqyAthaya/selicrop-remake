<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPortfolioManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_portfolio_project_without_exposing_drafts(): void
    {
        $admin = Admin::create(['name' => 'Admin', 'username' => 'seli-admin', 'password' => Hash::make('correct-password')]);

        $this->actingAs($admin, 'admin')->post(route('admin.portfolio.store'), [
            'name' => 'Portal Koperasi', 'slug' => 'portal-koperasi', 'summary' => 'Portal digital anggota.', 'description' => 'Layanan anggota terpadu.', 'category' => 'Pemerintahan', 'action' => 'publish',
        ])->assertRedirect(route('admin.portfolio.index'));

        $this->get('/projects')->assertOk()->assertSee('Portal Koperasi');
        $this->assertDatabaseHas('portfolio_projects', ['slug' => 'portal-koperasi', 'admin_id' => $admin->id, 'is_visible' => true]);

        PortfolioProject::factory()->create(['slug' => 'draft-portfolio', 'is_visible' => false]);
        $this->get('/projects')->assertDontSee('draft-portfolio');
    }
}
