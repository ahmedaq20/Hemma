<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'note',
        'website',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** Human-readable Arabic labels for partner types */
    public static array $types = [
        'financial'  => 'داعم مالي',
        'executive'  => 'شريك تنفيذي',
        'technical'  => 'شريك تقني',
        'media'      => 'شريك إعلامي',
        'other'      => 'أخرى',
    ];

    /** Return the full public URL for the logo, or null if not set. */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? Storage::disk('public')->url($this->logo) : null;
    }

    /** Arabic label for the partner's type */
    public function getTypeLabelAttribute(): string
    {
        return self::$types[$this->type] ?? 'أخرى';
    }
}
