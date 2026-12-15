<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\Storage;

trait CopiesSeedImage
{
    protected function copySeedImage(string $sourceRelative): ?string
    {
        $source = base_path($sourceRelative);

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
