<?php

namespace App\Providers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\ClassBatch;
use App\Models\ClassFormat;
use App\Models\Counter;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FeatureCard;
use App\Models\GalleryFilter;
use App\Models\GalleryItem;
use App\Models\HeritageMilestone;
use App\Models\HeritageValue;
use App\Models\HeroSection;
use App\Models\MasterclassCourse;
use App\Models\MasterclassCurriculum;
use App\Models\PageSection;
use App\Models\PressRelease;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Observers\SiteSettingObserver;
use App\Support\PageCache;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Ceiling on a stored image, in kilobytes.
     *
     * Validation runs on what the browser uploads, which is the crop editor's
     * re-encoded output rather than the file the client picked. That output is a
     * PNG for anything with transparency, so a 900 KB JPEG can come back several
     * megabytes — and the old 1 MB cap rejected it *after* the client had done
     * the work of cropping. The client-side resize still shrinks the image to its
     * target box; this only has to be loose enough not to fail that round trip.
     */
    private const IMAGE_MAX_KB = 4096;

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Hostinger terminates TLS at a proxy, so the request arrives as plain http.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // A stray `public/hot` (left behind by a killed `npm run dev`, or uploaded
        // by FTP) makes @vite serve every asset from the Vite dev server, e.g.
        // http://[::1]:5173. Those are cross-origin requests to a loopback
        // address, so the browser shows "wants to access other apps and services
        // on this device" and every asset 404s. Outside local dev we point the
        // hot file somewhere that will never exist, so it is always ignored.
        if (! $this->app->environment('local')) {
            Vite::useHotFile(storage_path('framework/vite.hot'));
        }

        SiteSetting::observe(SiteSettingObserver::class);

        // The layout.* keys are busted by SocialLink::booted() and
        // FooterLink::booted(), which between them cover all five.

        $this->registerContentCacheBusting();
        $this->registerImageUploadMacros();
    }

    /**
     * The public pages cache their whole CMS payload (see HomeController).
     * Whenever any content model is saved or deleted from the admin panel we
     * flush those page caches so the change is visible on the next request.
     */
    protected function registerContentCacheBusting(): void
    {
        $models = [
            HeroSection::class,
            PageSection::class,
            Counter::class,
            FeatureCard::class,
            Testimonial::class,
            Product::class,
            ProductCategory::class,
            BlogPost::class,
            // page.home caches BlogPost::with('category') and the blade prints
            // category->name, so a renamed category has to bust it too.
            BlogCategory::class,
            PressRelease::class,
            GalleryItem::class,
            GalleryFilter::class,
            MasterclassCourse::class,
            MasterclassCurriculum::class,
            ClassBatch::class,
            ClassFormat::class,
            HeritageMilestone::class,
            HeritageValue::class,
            TeamMember::class,
            FaqCategory::class,
            Faq::class,
        ];

        // The admin page editors write inside a transaction. Forgetting a key
        // before COMMIT lets a visitor in that window repopulate it from a
        // connection that cannot see the new rows, baking the old content back
        // in permanently. afterCommit() defers until the write is visible — and
        // runs inline when there is no transaction, so edits made through the
        // per-model Resources still flush immediately.
        $flush = fn () => DB::afterCommit(fn () => PageCache::flush());

        foreach ($models as $model) {
            $model::saved($flush);
            $model::deleted($flush);
        }
    }

    /**
     * Reusable FileUpload macros that normalize images in the browser (FilePond)
     * before upload, so we never store an oversized original. Requires no
     * server-side image library (GD/Imagick) since the resize is client-side.
     *
     * Both macros also open Filament's bundled Cropper.js editor, so the client
     * chooses the crop instead of accepting whatever a silent centre-crop keeps.
     * These two methods are the only place image handling is configured, so every
     * upload in the panel inherits the behaviour from here.
     */
    protected function registerImageUploadMacros(): void
    {
        // Captured by value: Macroable rebinds each closure to the FileUpload
        // instance *and* its scope, so self:: inside one would look for
        // FileUpload::IMAGE_MAX_KB and fail.
        $maxKb = self::IMAGE_MAX_KB;

        // Resize + crop to an exact target box, for slots whose shape the layout
        // fixes (heroes, cards, avatars). Never upscales a smaller image.
        //
        // NOTE: imageResizeMode('cover') + target size only downscales
        // proportionally; imageCropAspectRatio is what actually centre-crops the
        // image to the target shape (this is how Filament's own ->avatar() works).
        // That stays as the fallback for anyone who skips the editor.
        FileUpload::macro('coverCrop', function (int $width, int $height) use ($maxKb) {
            /** @var FileUpload $this */
            return $this
                ->imageResizeMode('cover')
                ->imageCropAspectRatio($width.':'.$height)
                ->imageResizeTargetWidth((string) $width)
                ->imageResizeTargetHeight((string) $height)
                ->imageResizeUpscale(false)
                ->imageEditor()
                // Exactly one ratio, which is what locks the crop box. Offering a
                // second (or null) would let the client change the slot's shape
                // and break the layout the crop exists to protect.
                ->imageEditorAspectRatios([$width.':'.$height])
                // Cropper's viewMode, not a crop mode: 2 keeps the box inside the
                // canvas so the client cannot crop past the edge of the image.
                ->imageEditorMode(2)
                ->imageEditorViewportWidth((string) $width)
                ->imageEditorViewportHeight((string) $height)
                // Cropper's default fill is black, which shows as a hard letterbox
                // against the cream panels if the box overhangs the image.
                ->imageEditorEmptyFillColor('#fcf9f5')
                ->maxSize($maxKb);
        });

        // Preserve aspect ratio, only downscale so the longest side <= $max
        // (for logos, favicons and the gallery masonry grid). Free crop with a few
        // presets is right here: these slots have no single correct shape.
        FileUpload::macro('boundedSize', function (int $max = 1200) use ($maxKb) {
            /** @var FileUpload $this */
            return $this
                ->imageResizeMode('contain')
                ->imageResizeTargetWidth((string) $max)
                ->imageResizeTargetHeight((string) $max)
                ->imageResizeUpscale(false)
                ->imageEditor()
                ->imageEditorAspectRatios([null, '1:1', '4:3', '16:9', '3:4'])
                ->imageEditorEmptyFillColor('#fcf9f5')
                ->maxSize($maxKb);
        });
    }
}
