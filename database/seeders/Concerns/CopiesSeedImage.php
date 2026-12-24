<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\Storage;

trait CopiesSeedImage
{
    protected function copySeedImage(string $sourceRelative): ?string
    {
        $source = base_path($sourceRelative);

        // The bundled .webp seed images live under public/assets, not the top-level assets folder.
        if (! file_exists($source)) {
            $source = public_path($sourceRelative);
        }

        if (! file_exists($source)) {
            return null;
        }

        $destRelative = 'seed/' . basename($sourceRelative);

        Storage::disk('public')->makeDirectory('seed');

        if (! Storage::disk('public')->exists($destRelative)) {
            Storage::disk('public')->put($destRelative, file_get_contents($source));
        }

        return $destRelative;
    }
}
