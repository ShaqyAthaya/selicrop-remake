<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBlogManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_publish_a_blog_post(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);

        $this->actingAs($admin, 'admin')
            ->post('/admin/blog-posts', [
                'title' => 'Contoh Artikel Baru',
                'slug' => 'contoh-artikel-baru',
                'excerpt' => 'Ringkasan artikel.',
                'body' => 'Isi artikel.',
                'category' => 'Teknologi',
                'action' => 'publish',
            ])
            ->assertRedirect(route('admin.blog-posts.index'));

        $this->assertDatabaseHas('blog_posts', [
            'slug' => 'contoh-artikel-baru',
            'status' => 'published',
            'admin_id' => $admin->id,
        ]);
        $this->assertDatabaseHas('blog_post_changes', [
            'blog_post_id' => BlogPost::query()->where('slug', 'contoh-artikel-baru')->value('id'),
            'admin_id' => $admin->id,
            'action' => 'published',
        ]);

        $this->get('/blogs/contoh-artikel-baru')
            ->assertOk()
            ->assertSee('Contoh Artikel Baru')
            ->assertSee('Isi artikel.');
    }

    public function test_draft_blog_posts_are_not_publicly_visible(): void
    {
        BlogPost::factory()->create(['slug' => 'draft-article']);

        $this->get('/blogs/draft-article')->assertNotFound();
    }

    public function test_legacy_public_blog_url_renders_migrated_database_content(): void
    {
        $this->get('/blogs/pentingnya-website-responsif-di-tahun-ini')
            ->assertOk()
            ->assertSee('Pentingnya Website Responsif di Tahun Ini')
            ->assertSee('Sebagian besar akses internet saat ini dilakukan melalui perangkat mobile.');
    }

    public function test_published_blog_posts_are_listed_and_searchable(): void
    {
        BlogPost::factory()->create([
            'title' => 'Panduan Keamanan Website',
            'slug' => 'panduan-keamanan-website',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/blogs?search=keamanan')
            ->assertOk()
            ->assertSee('Panduan Keamanan Website')
            ->assertSee('/blogs/panduan-keamanan-website');
    }

    public function test_admin_can_preview_saved_blog_post(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);
        $post = BlogPost::factory()->create(['body' => 'Isi yang aman untuk pratinjau.']);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.blog-posts.preview', $post->slug), [
                'title' => $post->title,
                'slug' => $post->slug,
                'excerpt' => $post->excerpt,
                'body' => $post->body,
                'category' => $post->category,
                'action' => 'preview',
            ])
            ->assertOk()
            ->assertSee('Isi yang aman untuk pratinjau.');
    }

    public function test_admin_can_upload_an_image_within_the_five_megabyte_limit(): void
    {
        Storage::fake('public');
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.blog-posts.store'), [
                'title' => 'Artikel dengan Gambar',
                'slug' => 'artikel-dengan-gambar',
                'excerpt' => 'Ringkasan.',
                'body' => 'Isi.',
                'image' => UploadedFile::fake()->image('cover.jpg')->size(300),
                'action' => 'draft',
            ])
            ->assertRedirect(route('admin.blog-posts.index'));

        $post = BlogPost::query()->where('slug', 'artikel-dengan-gambar')->firstOrFail();

        $this->assertNotNull($post->image_path);
        Storage::disk('public')->assertExists($post->image_path);
    }

    public function test_admin_cannot_upload_an_image_over_five_megabytes(): void
    {
        Storage::fake('public');
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.blog-posts.create'))
            ->post(route('admin.blog-posts.store'), [
                'title' => 'Artikel dengan Gambar Besar',
                'slug' => 'artikel-gambar-besar',
                'excerpt' => 'Ringkasan.',
                'body' => 'Isi.',
                'image' => UploadedFile::fake()->image('large.jpg')->size(5121),
                'action' => 'draft',
            ])
            ->assertRedirect(route('admin.blog-posts.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('blog_posts', ['slug' => 'artikel-gambar-besar']);
    }

    public function test_admin_can_archive_and_restore_a_blog_post(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);
        $post = BlogPost::factory()->create();

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.blog-posts.destroy', $post->slug))
            ->assertRedirect(route('admin.blog-posts.index'));

        $this->assertNotNull($post->fresh()->deleted_at);
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id]);

        $this->post(route('admin.blog-posts.restore', $post->slug))
            ->assertRedirect(route('admin.blog-posts.index'));

        $this->assertNull($post->fresh()->deleted_at);
        $this->assertDatabaseHas('blog_post_changes', [
            'blog_post_id' => $post->id,
            'admin_id' => $admin->id,
            'action' => 'restored',
        ]);
        $this->assertDatabaseHas('blog_post_changes', [
            'blog_post_id' => $post->id,
            'admin_id' => $admin->id,
            'action' => 'archived',
        ]);
    }

    public function test_archived_blog_post_can_be_edited_and_republished(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);
        $post = BlogPost::factory()->create();
        $post->delete();

        $this->actingAs($admin, 'admin')
            ->put(route('admin.blog-posts.update', $post->slug), [
                'title' => 'Artikel Dipulihkan',
                'slug' => $post->slug,
                'excerpt' => 'Ringkasan.',
                'body' => 'Isi.',
                'action' => 'publish',
            ])
            ->assertRedirect(route('admin.blog-posts.index'));

        $this->assertDatabaseHas('blog_posts', [
            'id' => $post->id,
            'title' => 'Artikel Dipulihkan',
            'status' => 'published',
            'deleted_at' => null,
            'admin_id' => $admin->id,
        ]);
    }

    public function test_admin_can_update_existing_published_blog_post_without_changing_its_slug(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'username' => 'seli-admin',
            'password' => Hash::make('correct-password'),
        ]);
        $post = BlogPost::factory()->create([
            'slug' => 'existing-published-article',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.blog-posts.update', $post->slug), [
                'title' => 'Judul yang Diperbarui',
                'slug' => $post->slug,
                'excerpt' => 'Ringkasan diperbarui.',
                'body' => 'Isi diperbarui.',
                'category' => 'Teknologi',
                'action' => 'publish',
            ])
            ->assertRedirect(route('admin.blog-posts.index'));

        $this->assertDatabaseHas('blog_posts', [
            'id' => $post->id,
            'slug' => 'existing-published-article',
            'title' => 'Judul yang Diperbarui',
            'admin_id' => $admin->id,
        ]);
    }
}
