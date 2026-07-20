<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Football extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'image_path',
        'material',
        'weight_range',
        'panel_count',
        'stitching',
        'surface',
        'bladder',
        'durability_rating',
        'fifa_quality_pro',
        'is_default_compare',
        'sort_order',
    ];

    protected $casts = [
        'fifa_quality_pro'    => 'boolean',
        'is_default_compare'  => 'boolean',
        'durability_rating'   => 'integer',
        'sort_order'          => 'integer',
    ];

    /**
     * Order footballs for display.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Balls shown on /compare when no specific selection is requested.
     */
    public function scopeDefaultCompare(Builder $query): Builder
    {
        return $query->where('is_default_compare', true);
    }

    /**
     * Render the durability rating as filled/empty stars, e.g. "★★★★☆".
     */
    public function getDurabilityStarsAttribute(): string
    {
        $filled = str_repeat('★', $this->durability_rating);
        $empty  = str_repeat('☆', 5 - $this->durability_rating);

        return $filled . $empty;
    }
}
