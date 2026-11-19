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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->string('category')->nullable();
            $table->string('detail_url')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->boolean('is_visible')->default(true)->index();
            $table->timestamp('deleted_at')->nullable()->index();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
        });

        DB::table('products')->insert([
            'name' => 'Aplikasi Kasir (POS) Berbasis Cloud',
            'slug' => 'aplikasi-kasir-pos-berbasis-cloud',
            'description' => 'Sistem kasir atau POS berbasis cloud untuk mendukung kebutuhan bisnis Anda.',
            'category' => 'Mobile App',
            'detail_url' => '/products/aplikasi-kasir-pos-berbasis-cloud',
            'is_visible' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
