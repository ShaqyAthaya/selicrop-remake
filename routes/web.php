<?php

use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioProjectController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\BlogController;
use App\Models\BlogPost;
use App\Models\PortfolioProject;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

$settingLines = static function (string $value): Collection {
    return collect(preg_split('/\R/', $value) ?: [])
        ->map(fn (string $line) => trim($line))
        ->filter()
        ->map(fn (string $name) => (object) ['name' => $name, 'description' => '', 'icon' => null, 'slug' => '']);
};
$settingPairs = static function (string $value): Collection {
    return collect(preg_split('/\R/', $value) ?: [])
        ->map(function (string $line): ?array {
            $parts = array_map('trim', explode('|', $line, 2));

            return count($parts) === 2 && $parts[0] !== '' ? ['title' => $parts[0], 'description' => $parts[1]] : null;
        })
        ->filter()
        ->values();
};

Route::get('/', function () use ($settingLines, $settingPairs) {
    $settings = Schema::hasTable('site_settings') ? SiteSetting::query()->pluck('value', 'key') : collect();
    $services = Schema::hasTable('services') ? Service::query()->where('is_visible', true)->limit(4)->get() : collect();

    return view('seli.home', [
        'siteSettings' => $settings,
        'homeServices' => $services->isNotEmpty() ? $services : $settingLines($settings['home_services'] ?? ''),
        'homeAdvantages' => $settingPairs($settings['home_advantages'] ?? ''),
        'homeFaq' => $settingPairs($settings['home_faq'] ?? ''),
    ]);
})->name('home');
Route::get('/about', function () {
    return view('seli.about', ['siteSettings' => Schema::hasTable('site_settings') ? SiteSetting::query()->pluck('value', 'key') : collect()]);
})->name('about');
Route::get('/services', function () {
    $services = Schema::hasTable('services') ? Service::query()->where('is_visible', true)->get() : collect();

    $settings = Schema::hasTable('site_settings') ? SiteSetting::query()->pluck('value', 'key') : collect();

    return view('seli.services', [
        'services' => $services,
        'hasManagedServices' => $services->isNotEmpty(),
        'siteSettings' => $settings,
    ]);
})->name('services');
Route::get('/products', function () {
    $products = Schema::hasTable('products') ? Product::query()->where('is_visible', true)->get() : collect();
    $settings = Schema::hasTable('site_settings') ? SiteSetting::query()->pluck('value', 'key') : collect();

    return view('seli.products', ['products' => $products, 'hasManagedProducts' => $products->isNotEmpty(), 'siteSettings' => $settings]);
})->name('products');
Route::get('/products/item/{slug}', [ProductController::class, 'publicShow'])->name('products.show');
Route::get('/projects', function () {
    $projects = Schema::hasTable('portfolio_projects') ? PortfolioProject::query()->where('is_visible', true)->get() : collect();
    $settings = Schema::hasTable('site_settings') ? SiteSetting::query()->pluck('value', 'key') : collect();

    return view('seli.projects', ['portfolioProjects' => $projects, 'siteSettings' => $settings]);
})->name('projects');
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

    $settings = Schema::hasTable('site_settings') ? SiteSetting::query()->pluck('value', 'key') : collect();

    return view('seli.blogs', [
        'search' => $search,
        'posts' => $posts,
        'hasLegacyResponsivePost' => $hasLegacyResponsivePost,
        'siteSettings' => $settings,
    ]);
})->name('blogs');
Route::get('/contact', function () {
    return view('seli.contact', ['siteSettings' => Schema::hasTable('site_settings') ? SiteSetting::query()->pluck('value', 'key') : collect()]);
})->name('contact');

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
        Route::resource('services', ServiceController::class)
            ->except(['show'])
            ->parameters(['services' => 'service'])
            ->withTrashed(['edit', 'update', 'destroy']);
        Route::post('/services/{service}/restore', [ServiceController::class, 'restore'])->withTrashed()->name('services.restore');
        Route::resource('portfolio', PortfolioProjectController::class)
            ->except(['show'])
            ->parameters(['portfolio' => 'portfolioProject'])
            ->withTrashed(['edit', 'update', 'destroy']);
        Route::post('/portfolio/{portfolioProject}/restore', [PortfolioProjectController::class, 'restore'])->withTrashed()->name('portfolio.restore');
        Route::get('/site-content', [SiteContentController::class, 'edit'])->name('site-content.edit');
        Route::put('/site-content', [SiteContentController::class, 'update'])->name('site-content.update');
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
Route::get('/services/item/{slug}', [ServiceController::class, 'publicShow'])->name('services.show');
Route::get('/projects/item/{slug}', [PortfolioProjectController::class, 'publicShow'])->name('projects.show');

Route::view('/products/aplikasi-kasir-pos-berbasis-cloud', 'seli.aplikasi-kasir-pos-berbasis-cloud')->name('products.pos');
Route::view('/products/cat-mobile-app', 'seli.cat-mobile-app')->name('products.mobile-app');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/blogs/pentingnya-website-responsif-di-tahun-ini', [BlogController::class, 'legacyResponsive'])->name('blogs.responsive');
