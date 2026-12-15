<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use App\Models\ClassFormat;
use App\Models\FeatureCard;
use App\Models\GalleryItem;
use App\Models\HeroSection;
use App\Models\MasterclassCourse;
use App\Models\PageSection;
use App\Models\PressRelease;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Converts the site's raster images (in public/assets/images and the public
 * storage disk) to resized WebP, then rewrites the CMS records that point at
 * the old .png/.jpg files so the live pages serve the small WebP versions.
 *
 * Safe and idempotent — re-running only touches images without an up-to-date
 * WebP sibling and rows still pointing at a non-WebP file. Run it on the server
 * after deploy (Hostinger PHP ships GD with WebP support):
 *
 *   php artisan images:optimize          # convert + rewrite DB
 *   php artisan images:optimize --dry-run
 */
class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--dry-run : Report what would change without writing}';

    protected $description = 'Convert site images to resized WebP and repoint CMS records at them';

    /** Longest-side cap and WebP quality. */
    protected int $maxDim = 1600;

    protected int $quality = 80;

    /** Eloquent models + columns holding a public-storage path (e.g. "seed/x.png"). */
    protected array $storageColumns = [
        HeroSection::class => ['background_image_path'],
        BlogPost::class => ['cover_image_path', 'og_image_path'],
        GalleryItem::class => ['image_path', 'thumbnail_path'],
        MasterclassCourse::class => ['preview_image_path'],
        Product::class => ['image_path'],
        TeamMember::class => ['photo_path'],
        Testimonial::class => ['avatar_path'],
        // These five were uploadable but never repointed, so a PNG or JPEG in any
        // of them stayed at full size while everything around it became WebP.
        PageSection::class => ['image_path'],
        FeatureCard::class => ['image_path'],
        PressRelease::class => ['logo_path', 'image_path'],
        ClassFormat::class => ['image_path'],
    ];

    /**
     * Columns holding a JSON array of storage paths.
     *
     * rewriteStorageColumns() reads a column as a string, so products.gallery —
     * the two extra product photos — was skipped entirely.
     */
    protected array $jsonArrayColumns = [
        Product::class => ['gallery'],
    ];

    /** Columns holding a full public asset URL (e.g. ".../assets/images/x.png"). */
    protected array $urlColumns = [
        FeatureCard::class => ['image_url'],
    ];

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');

        if (! function_exists('imagewebp')) {
            $this->error('GD WebP support (imagewebp) is not available in this PHP build.');

            return self::FAILURE;
        }

        $this->info(($dry ? '[dry-run] ' : '') . 'Converting images to WebP...');
        $this->convertDirectory(public_path('assets/images'), $dry);
        $this->convertStorage($dry);

        $this->info(($dry ? '[dry-run] ' : '') . 'Repointing CMS records...');
        $rewritten = $this->rewriteStorageColumns($dry)
            + $this->rewriteJsonArrayColumns($dry)
            + $this->rewriteSettingImages($dry)
            + $this->rewriteUrlColumns($dry);
        $this->info("Rows updated: {$rewritten}");

        if (! $dry) {
            Cache::flush();
            $this->info('Cache flushed.');
        }

        return self::SUCCESS;
    }

    protected function convertStorage(bool $dry): void
    {
        $disk = Storage::disk('public');

        foreach ($disk->allFiles() as $file) {
            if (! preg_match('/\.(png|jpe?g)$/i', $file)) {
                continue;
            }
            $this->convertFile($disk->path($file), $dry);
        }
    }

    protected function convertDirectory(string $dir, bool $dry): void
    {
        if (! is_dir($dir)) {
            return;
        }

        foreach (glob($dir . DIRECTORY_SEPARATOR . '*.{png,jpg,jpeg,PNG,JPG,JPEG}', GLOB_BRACE) ?: [] as $path) {
            $this->convertFile($path, $dry);
        }
    }

    protected function convertFile(string $src, bool $dry): void
    {
        $dest = preg_replace('/\.(png|jpe?g)$/i', '.webp', $src);

        // Skip when an up-to-date WebP already exists.
        if (is_file($dest) && filemtime($dest) >= filemtime($src)) {
            return;
        }

        if ($dry) {
            $this->line('  would convert: ' . $this->rel($src));

            return;
        }

        if ($this->toWebp($src, $dest)) {
            $before = filesize($src);
            $after = filesize($dest);
            $this->line(sprintf('  %s  %s -> %s', $this->rel($src), $this->kb($before), $this->kb($after)));
        }
    }

    protected function toWebp(string $src, string $dest): bool
    {
        $info = @getimagesize($src);
        if ($info === false) {
            return false;
        }

        $img = match ($info['mime']) {
            'image/png' => @imagecreatefrompng($src),
            'image/jpeg' => @imagecreatefromjpeg($src),
            default => null,
        };

        if (! $img) {
            return false;
        }

        [$w, $h] = $info;
        $longest = max($w, $h);
        if ($longest > $this->maxDim) {
            $scaled = imagescale($img, (int) round($w * $this->maxDim / $longest));
            if ($scaled !== false) {
                imagedestroy($img);
                $img = $scaled;
            }
        }

        imagepalettetotruecolor($img);
        imagealphablending($img, false);
        imagesavealpha($img, true);

        $ok = imagewebp($img, $dest, $this->quality);
        imagedestroy($img);

        return $ok;
    }

    protected function rewriteStorageColumns(bool $dry): int
    {
        $disk = Storage::disk('public');
        $count = 0;

        foreach ($this->storageColumns as $model => $columns) {
            foreach ($model::query()->get() as $record) {
                $changed = false;

                foreach ($columns as $col) {
                    $value = $record->getAttribute($col);
                    if (! is_string($value) || ! preg_match('/\.(png|jpe?g)$/i', $value)) {
                        continue;
                    }

                    $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $value);
                    if ($disk->exists($webp)) {
                        $record->setAttribute($col, $webp);
                        $changed = true;
                    }
                }

                if ($changed) {
                    $count++;
                    $dry ? $this->line('  would repoint ' . class_basename($model) . " #{$record->getKey()}")
                        : $record->saveQuietly();
                }
            }
        }

        return $count;
    }

    /**
     * The JSON-array columns, one path at a time.
     *
     * products.gallery is cast to an array, so getAttribute() hands back a list
     * rather than a string and rewriteStorageColumns() skipped every entry.
     */
    protected function rewriteJsonArrayColumns(bool $dry): int
    {
        $disk = Storage::disk('public');
        $count = 0;

        foreach ($this->jsonArrayColumns as $model => $columns) {
            foreach ($model::query()->get() as $record) {
                $changed = false;

                foreach ($columns as $col) {
                    $paths = $record->getAttribute($col);

                    if (! is_array($paths) || $paths === []) {
                        continue;
                    }

                    $rewritten = array_map(function ($path) use ($disk, &$changed) {
                        if (! is_string($path) || ! preg_match('/\.(png|jpe?g)$/i', $path)) {
                            return $path;
                        }

                        $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $path);

                        if (! $disk->exists($webp)) {
                            return $path;
                        }

                        $changed = true;

                        return $webp;
                    }, $paths);

                    $record->setAttribute($col, $rewritten);
                }

                if ($changed) {
                    $count++;
                    $dry ? $this->line('  would repoint '.class_basename($model)." #{$record->getKey()} (gallery)")
                        : $record->saveQuietly();
                }
            }
        }

        return $count;
    }

    /**
     * site_settings rows of type "image", whose value is a storage path.
     *
     * The brand logo, favicon, OG image and the contact facility photo all live
     * here, and none of them were ever repointed.
     */
    protected function rewriteSettingImages(bool $dry): int
    {
        $disk = Storage::disk('public');
        $count = 0;

        foreach (SiteSetting::query()->where('type', 'image')->get() as $setting) {
            $value = $setting->value;

            if (! is_string($value) || ! preg_match('/\.(png|jpe?g)$/i', $value)) {
                continue;
            }

            $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $value);

            if (! $disk->exists($webp)) {
                continue;
            }

            $count++;

            if ($dry) {
                $this->line("  would repoint setting {$setting->key}");

                continue;
            }

            $setting->value = $webp;
            $setting->saveQuietly();
        }

        if ($count > 0 && ! $dry) {
            SiteSetting::flushCache();
        }

        return $count;
    }

    protected function rewriteUrlColumns(bool $dry): int
    {
        $count = 0;

        foreach ($this->urlColumns as $model => $columns) {
            foreach ($model::query()->get() as $record) {
                $changed = false;

                foreach ($columns as $col) {
                    $value = $record->getAttribute($col);
                    if (! is_string($value) || ! preg_match('#/assets/images/[^/]+\.(png|jpe?g)$#i', $value)) {
                        continue;
                    }

                    // Only rewrite when the public WebP file actually exists.
                    $relative = ltrim(parse_url($value, PHP_URL_PATH) ?: '', '/');
                    $webpRel = preg_replace('/\.(png|jpe?g)$/i', '.webp', $relative);
                    if (is_file(public_path($webpRel))) {
                        $record->setAttribute($col, preg_replace('/\.(png|jpe?g)$/i', '.webp', $value));
                        $changed = true;
                    }
                }

                if ($changed) {
                    $count++;
                    $dry ? $this->line('  would repoint ' . class_basename($model) . " #{$record->getKey()}")
                        : $record->saveQuietly();
                }
            }
        }

        return $count;
    }

    protected function rel(string $path): string
    {
        return str_replace(base_path() . DIRECTORY_SEPARATOR, '', $path);
    }

    protected function kb(int $bytes): string
    {
        return number_format($bytes / 1024, 0) . ' KB';
    }
}
