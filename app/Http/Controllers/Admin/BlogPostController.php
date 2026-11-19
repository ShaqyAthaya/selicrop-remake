<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $posts = BlogPost::query()->with(['changes' => fn ($query) => $query->latest('changed_at')->limit(1), 'changes.admin'])->latest()->paginate(15);
        $archivedPosts = BlogPost::onlyTrashed()->with(['changes' => fn ($query) => $query->latest('changed_at')->limit(1), 'changes.admin'])->latest('deleted_at')->get();

        return view('admin.blog-posts.index', ['posts' => $posts, 'archivedPosts' => $archivedPosts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.blog-posts.form', ['post' => new BlogPost]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $action = $validated['action'];
        $image = $validated['image'] ?? null;
        unset($validated['action']);
        unset($validated['image']);

        $post = new BlogPost($validated);
        if ($image) {
            $post->image_path = $image->store('blog-posts', 'public');
        }
        $post->admin()->associate($request->user('admin'));
        $this->applyPublicationState($post, $action);
        $post->save();
        $post->changes()->create([
            'admin_id' => $request->user('admin')->id,
            'action' => $action === 'publish' ? 'published' : 'created',
            'changed_at' => now(),
        ]);

        return redirect()->route('admin.blog-posts.index')->with('status', 'Artikel berhasil disimpan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogPost $blogPost): View
    {
        return view('admin.blog-posts.form', ['post' => $blogPost]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $validated = $this->validatedData($request, $blogPost);
        $action = $validated['action'];
        $image = $validated['image'] ?? null;
        unset($validated['action']);
        unset($validated['image']);

        $blogPost->fill($validated);
        if ($blogPost->trashed()) {
            $blogPost->restore();
        }

        if ($image) {
            if ($blogPost->image_path) {
                Storage::disk('public')->delete($blogPost->image_path);
            }

            $blogPost->image_path = $image->store('blog-posts', 'public');
        }
        $blogPost->admin()->associate($request->user('admin'));
        $this->applyPublicationState($blogPost, $action);
        $blogPost->save();
        $blogPost->changes()->create([
            'admin_id' => $request->user('admin')->id,
            'action' => $action === 'publish' ? 'published' : 'updated',
            'changed_at' => now(),
        ]);

        return redirect()->route('admin.blog-posts.index')->with('status', 'Artikel berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $blogPost->delete();
        $blogPost->changes()->create([
            'admin_id' => $request->user('admin')->id,
            'action' => 'archived',
            'changed_at' => now(),
        ]);

        return redirect()->route('admin.blog-posts.index')->with('status', 'Artikel dipindahkan ke arsip.');
    }

    public function restore(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $blogPost->restore();
        $blogPost->changes()->create([
            'admin_id' => $request->user('admin')->id,
            'action' => 'restored',
            'changed_at' => now(),
        ]);

        return redirect()->route('admin.blog-posts.index')->with('status', 'Artikel dipulihkan.');
    }

    public function preview(Request $request, BlogPost $blogPost): View|RedirectResponse
    {
        $validated = $this->validatedData($request, $blogPost);
        unset($validated['action']);
        $post = clone $blogPost;
        $post->fill($validated);

        return view('admin.blog-posts.preview', ['post' => $post]);
    }

    /**
     * @return array{title: string, slug: string, excerpt: string, body: string, category?: ?string, image?: UploadedFile, action: string}
     */
    private function validatedData(Request $request, ?BlogPost $post = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('blog_posts', 'slug')->ignore($post)],
            'excerpt' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'string', 'max:100000'],
            'category' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'extensions:jpeg,jpg,png,webp'],
            'action' => ['required', 'in:draft,publish,preview'],
        ]);
    }

    private function applyPublicationState(BlogPost $post, string $action): void
    {
        if ($action === 'preview') {
            return;
        }

        if ($action === 'publish') {
            $post->status = 'published';
            $post->published_at ??= now();

            return;
        }

        $post->status = 'draft';
        $post->published_at = null;
    }
}
