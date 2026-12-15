<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Pages\PageEditors\BasePageEditor;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** The panel itself: access control, navigation structure and every screen. */
class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    #[Test]
    public function the_dashboard_lists_a_shortcut_for_every_website_page(): void
    {
        $this->actingAs($this->admin());

        $response = $this->get(Dashboard::getUrl());
        $response->assertSuccessful();

        $expected = collect(Filament::getPanel('admin')->getPages())
            ->filter(fn (string $page): bool => is_subclass_of($page, BasePageEditor::class)
                && $page::getNavigationGroup() === 'Website Pages');

        $this->assertGreaterThanOrEqual(18, $expected->count(), 'Expected a shortcut per public page.');

        foreach ($expected as $page) {
            $response->assertSee($page::getNavigationLabel(), escape: false);
            $response->assertSee($page::getUrl(), escape: false);
        }
    }

    /**
     * Every screen the sidebar offers has to open. A page editor that throws on
     * mount is invisible until someone clicks it, which is exactly when the
     * client finds it.
     *
     * @return array<string, array{0: string}>
     */
    public static function navigationUrls(): array
    {
        return [
            'dashboard' => ['/admin'],
            'site settings' => ['/admin/manage-site-settings'],
            'popups and forms' => ['/admin/pages/popups'],
            'icons' => ['/admin/pages/icons'],
            'products' => ['/admin/products'],
            'product categories' => ['/admin/product-categories'],
            'blog posts' => ['/admin/blog-posts'],
            'blog categories' => ['/admin/blog-categories'],
            'press releases' => ['/admin/press-releases'],
            'gallery images' => ['/admin/gallery-items'],
            'gallery filters' => ['/admin/gallery-filters'],
            'testimonials' => ['/admin/testimonials'],
            'team members' => ['/admin/team-members'],
            'faqs' => ['/admin/pages/faq'],
            'faq categories' => ['/admin/faq-categories'],
            'heritage milestones' => ['/admin/heritage-milestones'],
            'training modules' => ['/admin/masterclass-curriculums'],
            'contact subjects' => ['/admin/contact-subjects'],
            'navigation links' => ['/admin/footer-links'],
            'social links' => ['/admin/social-links'],
            'training bookings' => ['/admin/class-bookings'],
            'contact messages' => ['/admin/contact-messages'],
            'newsletter' => ['/admin/newsletter-subscriptions'],
        ];
    }

    #[Test]
    #[DataProvider('navigationUrls')]
    public function the_screen_opens(string $url): void
    {
        $this->actingAs($this->admin())
            ->get($url)
            ->assertSuccessful();
    }

    #[Test]
    public function the_panel_is_closed_to_guests_and_to_non_admins(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $notAnAdmin = User::create([
            'name' => 'Visitor',
            'email' => 'visitor@orhues.test',
            'password' => 'password',
            'is_admin' => false,
        ]);

        $this->actingAs($notAnAdmin)->get('/admin')->assertForbidden();
    }

    #[Test]
    public function site_settings_does_not_repeat_fields_owned_by_a_page_editor(): void
    {
        $this->actingAs($this->admin());

        $response = $this->get(ManageSiteSettings::getUrl());
        $response->assertSuccessful();

        // Page-scoped keys belong to their page's editor. Showing them here too
        // gives the same field two homes and two auto-generated labels.
        foreach (ManageSiteSettings::PAGE_OWNED_GROUPS as $group) {
            $this->assertStringNotContainsString(
                '__'.$group.'-tab',
                $response->getContent(),
                'Site Settings still shows a tab for the page-owned "'.$group.'" group.'
            );
        }
    }
}
