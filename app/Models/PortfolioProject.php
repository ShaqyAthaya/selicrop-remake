<?php

namespace App\Models;

use Database\Factories\PortfolioProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PortfolioProject extends Model
{
    /** @use HasFactory<PortfolioProjectFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'slug', 'summary', 'description', 'image_path', 'category', 'url', 'is_visible', 'admin_id'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
