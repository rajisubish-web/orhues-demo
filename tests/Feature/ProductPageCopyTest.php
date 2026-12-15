<?php

namespace Tests\Feature;

use App\Filament\Pages\PageEditors\ShopPageEditor;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * The product page's own wording, which the Shop screen edits.
 *
 * /shop/{slug} is a template rather than a page, so its copy lives under the
 * page_slug "product_show" — the same convention benefit_detail uses — and is
 * edited from a band on the Shop screen. PageEditorTest's round trip checks each
 * editor against its own public route, which for the Shop screen is /shop, so
 * these bands need their own assertion against a product URL.
 */
class ProductPageCopyTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    #[Test]
    public function the_shop_screen_edits_the_wording_on_a_product_page(): void
    {
        $product = Product::query()->where('is_active', true)->firstOrFail();

        $this->actingAs($this->admin());

        $sentinels = [
            'section.product_show__about.heading' => 'ZZ-ABOUT-HEADING',
            'section.product_show__how_to_use.heading' => 'ZZ-HOWTO-HEADING',
            'section.product_show__quality.heading' => 'ZZ-QUALITY-HEADING',
            'section.product_show__related.heading' => 'ZZ-RELATED-HEADING',
        ];

        $component = Livewire::test(ShopPageEditor::class);

        foreach ($sentinels as $path => $sentinel) {
            $component->set('data.'.$path, $sentinel);
        }

        $component->call('save')->assertHasNoErrors();

        $response = $this->get(route('shop.show', $product));
        $response->assertSuccessful();

        foreach ($sentinels as $path => $sentinel) {
            $this->assertStringContainsString(
                $sentinel,
                $response->getContent(),
                'Saved '.$path.' on the Shop screen but the product page does not show it.'
            );
        }

        // And the Shop listing must be unaffected — these bands are not its.
        $this->get(route('shop'))
            ->assertSuccessful()
            ->assertDontSee('ZZ-ABOUT-HEADING');
    }

    /** Clearing a field restores the wording the template ships with. */
    #[Test]
    public function clearing_a_product_page_field_restores_the_default(): void
    {
        $product = Product::query()->where('is_active', true)->firstOrFail();

        $this->actingAs($this->admin());

        Livewire::test(ShopPageEditor::class)
            ->set('data.section.product_show__about.heading', 'ZZ-ABOUT-HEADING')
            ->call('save');

        $this->get(route('shop.show', $product))->assertSee('ZZ-ABOUT-HEADING', escape: false);

        Livewire::test(ShopPageEditor::class)
            ->set('data.section.product_show__about.heading', '')
            ->set('data.section.product_show__about.eyebrow', '')
            ->call('save');

        $this->get(route('shop.show', $product))
            ->assertDontSee('ZZ-ABOUT-HEADING')
            ->assertSee('About this product', escape: false);
    }
}
