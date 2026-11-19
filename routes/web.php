<?php

use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\BlogController;
use App\Models\BlogPost;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::view('/', 'seli.home')->name('home');
Route::view('/about', 'seli.about')->name('about');
Route::view('/services', 'seli.services')->name('services');
Route::get('/products', function () {
    $products = Schema::hasTable('products') ? Product::query()->where('is_visible', true)->get() : collect();

    return view('seli.products', ['products' => $products, 'hasManagedProducts' => $products->isNotEmpty()]);
})->name('products');
Route::get('/products/item/{slug}', [ProductController::class, 'publicShow'])->name('products.show');
Route::view('/projects', 'seli.projects')->name('projects');
Route::get('/blogs', function (Request $request) {
    $search = $request->string('search')->trim()->toString();
    $publishedPosts = Schema::hasTable('blog_posts') ? BlogPost::query()
        ->where('status', 'published')
        ->whereNull('deleted_at')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->get() : collect();
    $hasLegacyResponsivePost = $publishedPosts->contains('slug', 'pentingnya-website-responsif-di-tahun-ini');
    $posts = $publishedPosts
        ->when($search !== '', function ($query) use ($search) {
            return $query->filter(fn (BlogPost $post) => str_contains(mb_strtolower($post->title.' '.$post->excerpt), mb_strtolower($search)));
        })->sortByDesc('published_at')->values();

    return view('seli.blogs', [
        'search' => $search,
        'posts' => $posts,
        'hasLegacyResponsivePost' => $hasLegacyResponsivePost,
    ]);
})->name('blogs');
Route::view('/contact', 'seli.contact')->name('contact');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])
            ->name('login.store');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/blog-posts/{blogPost}/preview', [BlogPostController::class, 'preview'])->name('blog-posts.preview');
        Route::resource('blog-posts', BlogPostController::class)
            ->except(['show'])
            ->parameters(['blog-posts' => 'blogPost'])
            ->withTrashed(['edit', 'update', 'destroy']);
        Route::post('/blog-posts/{blogPost}/restore', [BlogPostController::class, 'restore'])
            ->withTrashed()
            ->name('blog-posts.restore');
        Route::resource('products', ProductController::class)
            ->except(['show'])
            ->parameters(['products' => 'product'])
            ->withTrashed(['edit', 'update', 'destroy']);
        Route::post('/products/{product}/restore', [ProductController::class, 'restore'])
            ->withTrashed()
            ->name('products.restore');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});

Route::view('/services/software-development', 'seli.software-development')->name('services.software-development');
Route::view('/services/web-programming', 'seli.web-programming')->name('services.web-programming');
Route::redirect('/services/detail/software-development', '/services/software-development', 301);
Route::get('/services/detail/{service}', function (string $service) {
    abort_unless(in_array($service, [
        'company-profile',
        'landing-page',
        'custom-development',
        'redesain-website',
        'perbaikan-website',
        'software-development',
    ], true), 404);

    return view('seli.'.$service);
})->name('services.detail');

Route::view('/products/aplikasi-kasir-pos-berbasis-cloud', 'seli.aplikasi-kasir-pos-berbasis-cloud')->name('products.pos');
Route::view('/products/cat-mobile-app', 'seli.cat-mobile-app')->name('products.mobile-app');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/blogs/pentingnya-website-responsif-di-tahun-ini', [BlogController::class, 'legacyResponsive'])->name('blogs.responsive');
