<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt');
            $table->longText('body');
            $table->string('image_path')->nullable();
            $table->string('category')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('deleted_at')->nullable()->index();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
        });

        DB::table('blog_posts')->insert([
            'title' => 'Pentingnya Website Responsif di Tahun Ini',
            'slug' => 'pentingnya-website-responsif-di-tahun-ini',
            'excerpt' => 'Pengguna perangkat seluler terus bertambah. Pastikan website Anda nyaman diakses dari berbagai ukuran layar.',
            'body' => "Sebagian besar akses internet saat ini dilakukan melalui perangkat mobile. Oleh karena itu, memiliki website yang responsif bukan lagi pilihan, melainkan keharusan.\n\nWebsite responsif secara otomatis menyesuaikan tampilan sesuai ukuran layar perangkat pengunjung, baik desktop, tablet, maupun smartphone. Ini memastikan pengalaman pengguna yang optimal di semua perangkat.\n\nMengapa Website Responsif Penting?\n\nPengalaman Pengguna Lebih Baik — Pengunjung tidak perlu zoom in/out untuk membaca konten.\nSEO Lebih Baik — Google memprioritaskan website mobile-friendly di hasil pencarian.\nKonversi Lebih Tinggi — Website yang mudah digunakan meningkatkan kemungkinan pengunjung menjadi pelanggan.\nBiaya Maintenance Lebih Rendah — Satu website untuk semua perangkat, tidak perlu versi desktop dan mobile terpisah.\n\nJika website bisnis Anda belum responsif, sekarang adalah waktu yang tepat untuk melakukan upgrade. Hubungi kami untuk konsultasi gratis!",
            'category' => 'Teknologi',
            'status' => 'published',
            'published_at' => '2026-04-30 00:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
