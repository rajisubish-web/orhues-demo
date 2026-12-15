<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MasterclassCourse extends Model
{
    protected $table = 'masterclass_course';

    protected $fillable = [
        'title', 'tagline', 'description', 'price', 'currency',
        'modules_count', 'video_hours', 'assets_count', 'has_certification',
        'preview_image_path', 'preview_video_url',
        'guarantee_text', 'cta_label', 'cta_url',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'video_hours' => 'decimal:1',
        'modules_count' => 'integer',
        'assets_count' => 'integer',
        'has_certification' => 'boolean',
    ];

    public static function current(): ?self
    {
        return static::query()->first();
    }

    public function getPreviewImageUrlAttribute(): ?string
    {
        return $this->preview_image_path
            ? Storage::disk('public')->url($this->preview_image_path)
            : null;
    }

    public function getFormattedPriceAttribute(): string
    {
        $symbol = match ($this->currency) {
            'INR' => '₹',
            'USD' => '$',
            'EUR' => '€',
            default => $this->currency . ' ',
        };

        return $symbol . number_format((float) $this->price, 0);
    }
}
