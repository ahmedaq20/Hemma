<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomepageSection extends Model
{
    protected $fillable = [
        'section_key',
        'is_visible',
        'content',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'content'    => 'array',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Return all sections as a keyed array for the frontend.
     * Shape: [ 'hero' => ['is_visible' => true, 'content' => [...]], ... ]
     */
    public static function allForFrontend(): array
    {
        return static::all()
            ->keyBy('section_key')
            ->map(fn (self $s) => [
                'is_visible' => $s->is_visible,
                'content'    => $s->content ?? [],
            ])
            ->toArray();
    }
}
