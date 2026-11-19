<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'slug', 'description', 'image_path', 'category', 'detail_url', 'price', 'is_visible', 'admin_id'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'is_visible' => 'boolean'];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function changes(): HasMany
    {
        return $this->hasMany(ProductChange::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
