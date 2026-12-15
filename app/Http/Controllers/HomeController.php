<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ClassBatch;
use App\Models\ClassFormat;
use App\Models\Counter;
use App\Models\Faq;
use App\Models\FeatureCard;
use App\Models\GalleryFilter;
use App\Models\GalleryItem;
use App\Models\HeritageMilestone;
use App\Models\HeritageValue;
use App\Models\HeroSection;
use App\Models\MasterclassCourse;
use App\Models\MasterclassCurriculum;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\PressRelease;
use App\Models\ProductCategory;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\PageCache;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // CMS content changes rarely; cache the whole payload and bust it from
        // the content models' saved/deleted hooks (see AppServiceProvider).
        // Layout chrome (social links, settings) is provided by the view composer.
        $data = Cache::remember('page.home', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('home'),
            'heroCounters' => Counter::heroRow()->ordered()->get(),
            'testimonials' => Testimonial::featured()->ordered()->get(),
            'featuredProducts' => Product::showcase()->take(3)->get(),
            // Hero slides 2 and 3: the best seller, and the class.
            'heroProduct' => Product::active()->where('is_best_seller', true)->ordered()->first()
                ?? Product::showcase()->first(),
            'heroCourse' => MasterclassCourse::current(),
            'nextBatch' => ClassBatch::upcoming()->where('status', 'open')->first(),
            'journalPosts' => BlogPost::published()->blog()->with('category')->orderByDesc('published_at')->take(3)->get(),
            'services' => FeatureCard::active()->section('our_services')->ordered()->get(),
            'technology' => FeatureCard::active()->section('technology')->ordered()->take(3)->get(),
            'trustBadges' => FeatureCard::active()->section('home_trust_badges')->ordered()->get(),
            'pageSections' => PageSection::forPage('home'),
            'homeGallery' => GalleryItem::forSection('gallery')->images()->active()->ordered()->take(5)->get(),
            // The first five in the order the FAQ page shows them: by category, then within it.
            'faqs' => Faq::query()
                ->select('faqs.*')
                ->where('faqs.is_active', true)
                ->leftJoin('faq_categories', 'faq_categories.id', '=', 'faqs.faq_category_id')
                ->orderBy('faq_categories.sort_order')
                ->orderBy('faq_categories.id')
                ->orderBy('faqs.sort_order')
                ->orderBy('faqs.id')
                ->take(5)
                ->get(),
        ]);

        return view('home', $data);
    }

    public function heritage()
    {
        $data = Cache::remember('page.heritage', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('heritage'),
            'pageSections' => PageSection::forPage('heritage'),
            'milestones' => HeritageMilestone::ordered()->get(),
            'members' => TeamMember::active()->ordered()->get(),
            'keralaStats' => Counter::where('section', 'kerala_stats')->ordered()->get(),
        ]);

        return view('pages.heritage', $data);
    }

    public function gallery()
    {
        $data = Cache::remember('page.gallery', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('gallery'),
            'pageSections' => PageSection::forPage('gallery'),
            'featuredVideos' => GalleryItem::forSection('gallery_featured_videos')->active()->ordered()->get(),
            'galleryItems' => GalleryItem::forSection('gallery')->images()->active()->ordered()->get(),
        ]);

        return view('pages.gallery', $data);
    }

    public function masterclass()
    {
        $data = Cache::remember('page.masterclass', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('masterclass'),
            'course' => MasterclassCourse::current(),
            // The dated formats fill the card grid and the booking dropdown.
            'formats' => ClassFormat::active()->dated()->ordered()->get(),
            // Offers with no batch — the Internship — get their own tile under
            // the batch list rather than a row in it.
            'undatedFormats' => ClassFormat::active()->undated()->ordered()->get(),
            'batches' => ClassBatch::upcoming()->get(),
            'glance' => FeatureCard::active()->section('class_glance')->ordered()->get(),
            'curriculum' => MasterclassCurriculum::ordered()->get(),
            'students' => GalleryItem::forSection('class_students')->active()->ordered()->get(),
            'studentPhotos' => GalleryItem::forSection('class_student_photos')->images()->active()->ordered()->get(),
            'studentReviews' => GalleryItem::forSection('class_student_reviews')->videos()->active()->ordered()->get(),
            'batchGallery' => GalleryItem::forSection('class_batches')->images()->active()->ordered()->get(),
            'faqs' => Faq::active()->ordered()
                ->whereHas('category', fn ($q) => $q->where('slug', 'masterclass'))
                ->get(),
            'pageSections' => PageSection::forPage('masterclass'),
        ]);

        return view('pages.masterclass', $data);
    }

    public function services()
    {
        $data = Cache::remember('page.services', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('services'),
            'pageSections' => PageSection::forPage('services'),
            'services' => FeatureCard::active()->section('our_services')->ordered()->get(),
            'technology' => FeatureCard::active()->section('technology')->ordered()->take(3)->get(),
        ]);

        return view('pages.services', $data);
    }

    public function infrastructure()
    {
        $data = Cache::remember('page.infrastructure', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('infrastructure'),
            'pageSections' => PageSection::forPage('infrastructure'),
            'features' => FeatureCard::active()->section('infrastructure_features')->ordered()->get(),
            'steps' => FeatureCard::active()->section('infrastructure_process')->ordered()->get(),
        ]);

        return view('pages.infrastructure', $data);
    }

    public function technology()
    {
        $data = Cache::remember('page.technology', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('technology'),
            'pageSections' => PageSection::forPage('technology'),
            'technologies' => FeatureCard::active()->section('technology')->ordered()->get(),
        ]);

        return view('pages.technology', $data);
    }

    public function press()
    {
        $data = Cache::remember('page.press', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('press'),
            'pageSections' => PageSection::forPage('press'),
            'items' => PressRelease::active()->ordered()->get(),
        ]);

        return view('pages.press', $data);
    }

    public function shop()
    {
        $data = Cache::remember('page.shop', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('shop'),
            'pageSections' => PageSection::forPage('shop'),
            'trustBadges' => FeatureCard::active()->section('shop_trust')->ordered()->get(),
            'categories' => ProductCategory::active()->ordered()->get(),
            'products' => Product::active()->with('category')->ordered()->get(),
        ]);

        return view('pages.shop', $data);
    }

    public function testimonials()
    {
        $data = Cache::remember('page.testimonials', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('testimonials'),
            'pageSections' => PageSection::forPage('testimonials'),
            'testimonials' => Testimonial::ordered()->get(),
        ]);

        return view('pages.testimonials', $data);
    }

    public function team()
    {
        $data = Cache::remember('page.team', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('team'),
            'pageSections' => PageSection::forPage('team'),
            'members' => TeamMember::active()->ordered()->get(),
        ]);

        return view('pages.team', $data);
    }

    public function blog()
    {
        return view('pages.blog', [
            'posts' => BlogPost::published()->blog()->with('category')->orderByDesc('published_at')->paginate(9),
            'pageSections' => PageSection::forPage('blog'),
        ]);
    }

    public function product(Product $product)
    {
        // Route model binding also resolves products switched off in admin.
        abort_unless($product->is_active, 404);

        $data = Cache::remember("page.product.{$product->slug}", PageCache::ttl(), fn () => [
            'product' => $product->load('category'),
            // Same-category products first, then the rest of the showcase order.
            'relatedProducts' => Product::showcase()
                ->with('category')
                ->where('id', '!=', $product->id)
                ->get()
                ->sortBy(fn (Product $p) => $p->product_category_id === $product->product_category_id ? 0 : 1)
                ->take(3)
                ->values(),
            'trustBadges' => FeatureCard::active()->section('shop_trust')->ordered()->get(),
            'pageSections' => PageSection::forPage('shop'),
            // The product template's own wording. It is a template rather than a
            // page, so it gets its own page_slug — the same trick benefit_detail
            // uses — and is edited from a band on the Shop screen.
            'productSections' => PageSection::forPage('product_show'),
        ]);

        return view('pages.product-show', $data);
    }

    public function blogPost(BlogPost $post)
    {
        // Route model binding resolves drafts and future-dated posts too, so the
        // published() scope has to be re-applied here.
        abort_unless(! $post->isArticle() && $post->published_at && $post->published_at <= now(), 404);

        $data = Cache::remember("page.blog.{$post->slug}", PageCache::ttl(), fn () => [
            'post' => $post->load('category'),
            'relatedPosts' => BlogPost::published()
                ->blog()
                ->with('category')
                ->where('id', '!=', $post->id)
                ->when($post->blog_category_id, fn ($q) => $q->where('blog_category_id', $post->blog_category_id))
                ->orderByDesc('published_at')
                ->take(3)
                ->get(),
            'pageSections' => PageSection::forPage('blog'),
        ]);

        return view('pages.blog-show', $data);
    }

    public function benefits()
    {
        $data = Cache::remember('page.benefits', PageCache::ttl(), fn () => [
            'hero' => HeroSection::forPage('benefits'),
            'pageSections' => PageSection::forPage('benefits'),
            'benefits' => FeatureCard::active()->section('home_benefits')->ordered()->get(),
        ]);

        return view('pages.benefits', $data);
    }

    public function benefit(string $slug)
    {
        $benefit = FeatureCard::active()
            ->section('home_benefits')
            ->where('slug', $slug)
            ->firstOrFail();

        $data = Cache::remember("page.benefit.{$slug}", PageCache::ttl(), fn () => [
            'benefit' => $benefit,
            'relatedBenefits' => FeatureCard::active()
                ->section('home_benefits')
                ->where('id', '!=', $benefit->id)
                ->ordered()
                ->take(3)
                ->get(),
            'pageSections' => PageSection::forPage('benefit_detail'),
            'highlightCards' => FeatureCard::active()->section('benefit_highlights')->ordered()->get(),
        ]);

        return view('pages.benefit-detail', $data);
    }

    public function privacyPolicy()
    {
        return $this->legalView('privacy_policy', 'Privacy Policy');
    }

    public function terms()
    {
        return $this->legalView('terms', 'Terms of Service');
    }

    public function shipping()
    {
        return $this->legalView('shipping', 'Shipping');
    }

    private function legalView(string $slug, string $title)
    {
        $all = PageSection::where('page_slug', $slug)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.legal', [
            'title' => $title,
            'intro' => $all->firstWhere('section_key', 'intro'),
            'sections' => $all->where('section_key', '!=', 'intro')->values(),
        ]);
    }
}
