<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BlogController extends Controller
{
    public function show(string $slug): View
    {
        if (! Schema::hasTable('blog_posts')) {
            abort_unless($slug === 'pentingnya-website-responsif-di-tahun-ini', 404);

            return view('seli.pentingnya-website-responsif-di-tahun-ini');
        }

        $post = BlogPost::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNull('deleted_at')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->first();

        if ($post) {
            return view('seli.blog-post', ['post' => $post]);
        }

        throw new NotFoundHttpException;
    }

    public function legacyResponsive(Request $request): View
    {
        abort_unless(Schema::hasTable('blog_posts'), 404);

        $post = BlogPost::query()
            ->where('slug', 'pentingnya-website-responsif-di-tahun-ini')
            ->where('status', 'published')
            ->whereNull('deleted_at')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->first();

        abort_unless($post, 404);

        return view('seli.pentingnya-website-responsif-di-tahun-ini', ['post' => $post]);
    }
}
