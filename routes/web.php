<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'seli.home')->name('home');
Route::view('/about', 'seli.about')->name('about');
Route::view('/services', 'seli.services')->name('services');
Route::view('/products', 'seli.products')->name('products');
Route::view('/projects', 'seli.projects')->name('projects');
Route::get('/blogs', function (Request $request) {
    return view('seli.blogs', [
        'search' => $request->string('search')->trim()->toString(),
    ]);
})->name('blogs');
Route::view('/contact', 'seli.contact')->name('contact');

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
Route::view('/blogs/pentingnya-website-responsif-di-tahun-ini', 'seli.pentingnya-website-responsif-di-tahun-ini')->name('blogs.responsive');
