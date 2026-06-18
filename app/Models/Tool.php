<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tool extends Model
{
    use HasFactory;

    /**
     * Mirrors every non-PK/timestamp column from the tools migration.
     * If a seeder field is missing here, Eloquent silently drops it on
     * mass-assignment instead of erroring — so keep this in sync with
     * database/migrations/*_create_tools_table.php.
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'component',
        'icon',
        'icon_gradient_from',
        'icon_gradient_to',
        'rating',
        'usage_count',
        'is_active',
        'is_featured',
        'order',
        'meta_title',
        'meta_description',
        'og_image',
        'published_at',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'usage_count' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'order' => 'integer',
        'published_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}