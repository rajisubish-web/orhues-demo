<?php

namespace Tests\Feature;

use App\Filament\Pages\PageEditors\BasePageEditor;
use App\Filament\Pages\PageEditors\PageBlock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Every page editor, exercised against the page it edits.
 *
 * The editors declare their bands as data (see BasePageEditor::blocks()), so
 * these tests can walk that declaration rather than hard-coding a list of
 * fields that would drift the moment a band is added.
 */
class PageEditorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seed the content the templates expect.
     *
     * Several bands only render when their list has rows — the gallery's video
     * intro, heritage's milestones, the FAQ headings. Without the seeders those
     * sections never reach the page, and a round-trip test would report a
     * missing sentinel as an editor bug when it is an empty database.
     */
    protected bool $seed = true;

    /**
     * A data provider runs before the application boots, so this uses plain
     * filesystem calls rather than app_path() or the File facade.
     *
     * @return array<string, array{0: class-string<BasePageEditor>}>
     */
    public static function editors(): array
    {
        $dir = __DIR__.'/../../app/Filament/Pages/PageEditors';
        $cases = [];

        foreach (glob($dir.'/*.php') ?: [] as $path) {
            $class = 'App\\Filament\\Pages\\PageEditors\\'.basename($path, '.php');

            if (! class_exists($class) || ! is_subclass_of($class, BasePageEditor::class)) {
                continue;
            }

            if ((new \ReflectionClass($class))->isAbstract()) {
                continue;
            }

            $cases[basename($path, '.php')] = [$class];
        }

        return $cases;
    }

    /** @param class-string<BasePageEditor> $editor */
    #[Test]
    #[DataProvider('editors')]
    public function the_editor_screen_renders(string $editor): void
    {
        $this->actingAs($this->admin())
            ->get($editor::getUrl())
            ->assertSuccessful();
    }

    /**
     * Mounting must hydrate every block's state path, because
     * BasePageEditor::save() deliberately skips a block whose path is missing
     * from the submitted state. A block that never hydrates can never be saved.
     *
     * @param  class-string<BasePageEditor>  $editor
     */
    #[Test]
    #[DataProvider('editors')]
    public function every_block_hydrates_into_form_state(string $editor): void
    {
        $this->actingAs($this->admin());

        $component = Livewire::test($editor);
        $state = $component->get('data');

        foreach ($this->blocksOf($editor) as $block) {
            if ($block->type === PageBlock::TYPE_SETTINGS) {
                $this->assertArrayHasKey(
                    'settings',
                    $state,
                    $editor.': the settings block did not hydrate.'
                );

                continue;
            }

            $this->assertTrue(
                data_get($state, $block->statePath) !== null,
                $editor.': block "'.$block->label.'" ('.$block->statePath.') did not hydrate.'
            );
        }
    }

    /**
     * No two blocks on a page may own the same row, or saving one would silently
     * clear the columns the other renders.
     *
     * @param  class-string<BasePageEditor>  $editor
     */
    #[Test]
    #[DataProvider('editors')]
    public function no_two_blocks_share_a_state_path(string $editor): void
    {
        $paths = [];
        $settingsBlocks = 0;

        foreach ($this->blocksOf($editor) as $block) {
            // Several settings blocks legitimately share the "settings" path;
            // they are merged by key, not overwritten.
            if ($block->type === PageBlock::TYPE_SETTINGS) {
                $settingsBlocks++;

                continue;
            }

            $this->assertNotContains(
                $block->statePath,
                $paths,
                $editor.': two blocks both write '.$block->statePath.'.'
            );

            $paths[] = $block->statePath;
        }

        // A screen made entirely of settings blocks is legitimate — Popups &
        // Forms owns only site_settings keys — so it is enough that the editor
        // declares something writable, of either kind.
        $this->assertGreaterThan(
            0,
            count($paths) + $settingsBlocks,
            $editor.' declares no writable blocks.'
        );
    }

    /**
     * The round trip the client cares about: type something in the admin, press
     * Save, and see it on the website.
     *
     * One sentinel per copy band, all set in a single save, so this also proves
     * a multi-block save commits every band rather than just the first.
     *
     * @param  class-string<BasePageEditor>  $editor
     */
    #[Test]
    #[DataProvider('editors')]
    public function saving_a_copy_band_changes_the_public_page(string $editor): void
    {
        $route = $this->publicRouteOf($editor);

        if ($route === null) {
            $this->markTestSkipped($editor.' has no public route of its own.');
        }

        $this->actingAs($this->admin());

        $component = Livewire::test($editor);
        $sentinels = [];

        foreach ($this->blocksOf($editor) as $block) {
            if (! in_array($block->type, [PageBlock::TYPE_HERO, PageBlock::TYPE_SECTION], true)) {
                continue;
            }

            // A fallback band is only read when its primary is blank, and the
            // primary is being given a sentinel in this very save, so this one
            // legitimately will not show.
            if ($block->isFallback) {
                continue;
            }

            // A band borrowed from another page_slug belongs to a detail template
            // — the Shop screen edits the product page's wording — so it renders
            // at /shop/{slug}, not on this editor's own route. Covered by
            // ProductPageCopyTest instead.
            if (($block->scope['page_slug'] ?? $editor::pageSlug()) !== $editor::pageSlug()) {
                continue;
            }

            // Ordered by preference, not by the band's schema order: a heading is
            // printed by every template that has one, whereas an eyebrow is often
            // decorative and omitted, which would make this a test of the
            // template's taste rather than of the editor.
            $field = collect(['headline', 'heading', 'title', 'subheadline', 'subheading', 'body', 'eyebrow'])
                ->first(fn (string $name): bool => in_array($name, $block->fieldNames(), true));

            if ($field === null) {
                continue;
            }

            $sentinel = 'ZZ-'.Str::slug($block->statePath.'-'.$field).'-SENTINEL';
            $sentinels[$block->statePath.'.'.$field] = $sentinel;

            $component->set('data.'.$block->statePath.'.'.$field, $sentinel);
        }

        if ($sentinels === []) {
            $this->markTestSkipped($editor.' has no copy bands with a text field.');
        }

        $component->call('save')->assertHasNoErrors();

        $response = $this->get(route($route));
        $response->assertSuccessful();

        $missing = [];

        foreach ($sentinels as $where => $sentinel) {
            if (! str_contains($response->getContent(), $sentinel)) {
                $missing[] = $where;
            }
        }

        // Collected rather than asserted in the loop, so one dead band does not
        // stop the run and hide the others behind it.
        $this->assertSame(
            [],
            $missing,
            $editor.': saved these fields but '.$route.' does not show them — '
                .implode(', ', $missing)
        );
    }

    /**
     * The same round trip for the card and counter bands.
     *
     * These two block types are a scoped slice of their table that the template
     * renders in full, so unlike a product or blog list there is no "only the
     * first three show" caveat — if a sentinel does not appear, the page does not
     * read that section at all and the band is dead.
     *
     * @param  class-string<BasePageEditor>  $editor
     */
    #[Test]
    #[DataProvider('editors')]
    public function saving_a_card_or_counter_band_changes_the_public_page(string $editor): void
    {
        $route = $this->publicRouteOf($editor);

        if ($route === null) {
            $this->markTestSkipped($editor.' has no public route of its own.');
        }

        $this->actingAs($this->admin());

        $checked = 0;
        $dead = [];

        foreach ($this->blocksOf($editor) as $block) {
            if (! str_starts_with($block->statePath, 'cards.') && ! str_starts_with($block->statePath, 'counters.')) {
                continue;
            }

            // Counters label their caption "label"; cards use "title".
            $field = str_starts_with($block->statePath, 'counters.') ? 'label' : 'title';
            $sentinel = 'ZZ-'.Str::slug($block->statePath).'-SENTINEL';

            // A fresh component per band: each save is independent, so one dead
            // band cannot mask the next.
            $component = Livewire::test($editor);
            $rows = $component->get('data.'.$block->statePath);

            if (! is_array($rows) || $rows === []) {
                continue;   // nothing seeded for this band; nothing to prove
            }

            $firstKey = array_key_first($rows);
            $component->set('data.'.$block->statePath.'.'.$firstKey.'.'.$field, $sentinel)
                ->call('save')
                ->assertHasNoErrors();

            $response = $this->get(route($route));
            $response->assertSuccessful();

            if (! str_contains($response->getContent(), $sentinel)) {
                $dead[] = '"'.$block->label.'" ('.$block->statePath.')';
            }

            $checked++;
        }

        if ($checked === 0) {
            $this->markTestSkipped($editor.' has no populated card or counter bands.');
        }

        // Collected rather than asserted in the loop, so one dead band does not
        // stop the run and hide the others behind it.
        $this->assertSame(
            [],
            $dead,
            $editor.': these bands saved but '.$route.' never renders them — '
                .implode(', ', $dead)
        );
    }

    /** @return PageBlock[] */
    private function blocksOf(string $editor): array
    {
        $instance = app($editor);
        $method = new \ReflectionMethod($editor, 'blocks');
        $method->setAccessible(true);

        return $method->invoke($instance);
    }

    private function publicRouteOf(string $editor): ?string
    {
        $method = new \ReflectionMethod($editor, 'publicRoute');
        $method->setAccessible(true);

        return $method->invoke(null);
    }
}
