<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TeamMember extends Model
{
    protected $fillable = [
        'name', 'role', 'bio', 'photo_path',
        'socials', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'socials' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    /**
     * Members seeded without a real profile carry "#" per platform, which is
     * truthy — the team page then rendered social buttons that open a blank
     * tab. Drop any entry that has no destination.
     *
     * @return array<string, string>
     */
    public function getSocialsAttribute($value): array
    {
        $socials = is_array($value) ? $value : (json_decode((string) $value, true) ?: []);

        return array_filter(
            $socials,
            fn ($url): bool => is_string($url) && trim($url) !== '' && trim($url) !== '#',
        );
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo_path
            ? Storage::disk('public')->url($this->photo_path)
            : null;
    }
}
