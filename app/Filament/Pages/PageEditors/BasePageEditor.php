<?php

namespace App\Filament\Pages\PageEditors;

use App\Filament\Pages\Concerns\WritesSiteSettings;
use App\Filament\Pages\PageEditors\Concerns\BuildsPageBlocks;
use App\Filament\Pages\PageEditors\Concerns\RecordSchemas;
use App\Support\PageCache;
use Filament\Actions\Action as HeaderAction;
use Filament\Forms\Components\Actions\Action as FormAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * One admin screen per public page.
 *
 * A subclass declares the page's slug, its public route, and an ordered list of
 * PageBlocks matching the bands a visitor scrolls through. This class turns that
 * declaration into a single form with a single Save, so the client edits a whole
 * page in one place instead of hopping between Hero / Sections / Cards / Counters
 * screens.
 *
 * Rows are only written when they have content: a band the client leaves blank
 * stays absent from the database, so the public template keeps rendering its
 * existing fallback rather than an empty gap. Clearing every field on a band
 * deletes its row again.
 */
abstract class BasePageEditor extends Page implements HasForms
{
    use BuildsPageBlocks;
    use InteractsWithForms;
    use RecordSchemas;
    use WritesSiteSettings;

    protected static string $view = 'filament.pages.page-editor';

    /**
     * Two fields per row on a tablet upwards, one on a phone.
     *
     * A flat ->columns(2) is unusable below about 480px: paired text inputs
     * end up around 120px wide, and a band three levels deep (a repeater
     * inside a repeater inside a section) has almost nothing left.
     */
    protected const FIELD_COLUMNS = ['default' => 1, 'sm' => 2];

    protected static ?string $navigationGroup = 'Website Pages';

    public array $data = [];

    /** Things the save quietly refused or renamed, reported once at the end. */
    protected array $saveWarnings = [];

    /** hero_sections.page_slug / page_sections.page_slug for this page. */
    abstract public static function pageSlug(): string;

    /** @return PageBlock[] in the order they appear on the live page */
    abstract protected function blocks(): array;

    /** Named route of the public page, for the "View live page" button. */
    protected static function publicRoute(): ?string
    {
        return null;
    }

    /** /admin/pages/home rather than /admin/home-page-editor. */
    public static function getSlug(): string
    {
        return 'pages/'.str_replace('_', '-', static::pageSlug());
    }

    /** @var PageBlock[]|null */
    protected ?array $cachedBlocks = null;

    /** @return PageBlock[] */
    protected function resolvedBlocks(): array
    {
        return $this->cachedBlocks ??= $this->blocks();
    }

    public function mount(): void
    {
        $state = [];

        foreach ($this->resolvedBlocks() as $block) {
            match ($block->type) {
                PageBlock::TYPE_HERO,
                PageBlock::TYPE_SECTION => data_set(
                    $state,
                    $block->statePath,
                    $this->loadScopedRecord($block)
                ),
                PageBlock::TYPE_SINGLETON => data_set(
                    $state,
                    $block->statePath,
                    $block->model::query()->first()?->attributesToArray() ?? []
                ),
                PageBlock::TYPE_REPEATER => data_set(
                    $state,
                    $block->statePath,
                    $this->loadListRows($block)
                ),
                PageBlock::TYPE_SETTINGS => $state['settings'] = array_merge(
                    $state['settings'] ?? [],
                    $this->loadSettings($block->settingKeys)
                ),
                default => null,
            };
        }

        $this->form->fill($state);
    }

    /** Current values of a hero / page-section row, or its defaults if it has none yet. */
    protected function loadScopedRecord(PageBlock $block): array
    {
        $record = $block->query()->first();

        return $record?->attributesToArray() ?? $block->defaults;
    }

    /** @return array<int, array<string, mixed>> */
    protected function loadListRows(PageBlock $block): array
    {
        $query = $block->query();

        if ($block->writesSortOrder) {
            $query->orderBy('sort_order');
        }

        return $query->orderBy('id')->get()
            ->map(fn (Model $row) => $row->attributesToArray())
            ->all();
    }

    public function form(Form $form): Form
    {
        $sections = [];

        foreach ($this->resolvedBlocks() as $block) {
            $section = Section::make($block->label)
                ->icon($block->icon)
                ->collapsible()
                ->collapsed()
                ->persistCollapsed()
                // A page may hold several settings blocks, which all share the
                // "settings" state path — fold the label in so each section
                // remembers its own collapsed state.
                ->id(Str::slug($block->statePath.'-'.$block->label));

            if ($block->description) {
                $section = $section->description($block->description);
            }

            $sections[] = $block->isList()
                ? $section->schema([$this->listComponent($block)])
                : $section->statePath($block->statePath)->schema($block->schema)->columns(static::FIELD_COLUMNS);
        }

        return $form->schema($sections)->statePath('data');
    }

    protected function listComponent(PageBlock $block): Repeater
    {
        $singular = Str::singular(Str::lower($block->label));

        return Repeater::make($block->statePath)
            ->hiddenLabel()
            ->schema($block->schema)
            ->columns(static::FIELD_COLUMNS)
            ->collapsible()
            ->collapsed()
            ->cloneable()
            ->cloneAction(fn (FormAction $action): FormAction => $this->cloneRowAction($action, $block))
            ->reorderable($block->writesSortOrder)
            ->addActionLabel('Add '.$singular)
            ->itemLabel(fn (array $state): ?string => $this->rowLabel($state))
            ->defaultItems(0);
    }

    /**
     * Filament copies a repeater row's state verbatim, primary key included, so
     * syncList() would resolve the copy and the original to the same record: the
     * original gets overwritten by the copy and no new row is ever created.
     *
     * Blank the identity columns instead. They are re-derived on save — a slug
     * from the title, a fresh section_key — and uniqueValue() settles any clash.
     */
    protected function cloneRowAction(FormAction $action, PageBlock $block): FormAction
    {
        return $action->action(function (array $arguments, Repeater $component) use ($block): void {
            $items = $component->getState();
            $copy = $items[$arguments['item']];

            foreach (['id', ...$block->uniqueColumns] as $column) {
                // null rather than unset, so the Hidden field still has state to hydrate.
                $copy[$column] = null;
            }

            if ($uuid = $component->generateUuid()) {
                $items[$uuid] = $copy;
            } else {
                $items[] = $copy;
            }

            $component->state($items);
            $component->collapsed(false, shouldMakeComponentCollapsible: false);
            $component->callAfterStateUpdated();
        });
    }

    /** Readable summary of a collapsed list row. */
    protected function rowLabel(array $state): ?string
    {
        foreach (['title', 'name', 'label', 'question', 'heading', 'quote'] as $candidate) {
            if (filled($state[$candidate] ?? null)) {
                return Str::limit(strip_tags((string) $state[$candidate]), 60);
            }
        }

        if (filled($state['value'] ?? null)) {
            return trim(($state['value'] ?? '').($state['suffix'] ?? ''));
        }

        return null;
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $settingKeys = [];
        $this->saveWarnings = [];

        $write = function () use ($state, &$settingKeys) {
            foreach ($this->resolvedBlocks() as $block) {
                // Both saveScopedRecord() and syncList() treat "no values" as
                // "the editor emptied this block" and delete rows. A block whose
                // key is missing from the submitted state entirely is a different
                // thing — a bug, not an instruction — so skip it rather than
                // destroy content the client never touched.
                if ($block->type !== PageBlock::TYPE_SETTINGS && ! Arr::has($state, $block->statePath)) {
                    continue;
                }

                match ($block->type) {
                    PageBlock::TYPE_HERO,
                    PageBlock::TYPE_SECTION => $this->saveScopedRecord(
                        $block,
                        (array) data_get($state, $block->statePath, [])
                    ),
                    PageBlock::TYPE_SINGLETON => $this->saveSingleton(
                        $block,
                        (array) data_get($state, $block->statePath, [])
                    ),
                    PageBlock::TYPE_REPEATER => $this->syncList(
                        $block,
                        array_values((array) data_get($state, $block->statePath, []))
                    ),
                    PageBlock::TYPE_SETTINGS => $settingKeys = [...$settingKeys, ...$block->settingKeys],
                    default => null,
                };
            }

            if ($settingKeys !== []) {
                $this->saveSettings($settingKeys, (array) data_get($state, 'settings', []));
            }
        };

        try {
            DB::transaction($write);
        } catch (QueryException $exception) {
            report($exception);

            Notification::make()
                ->title('Nothing was saved')
                ->body('The database refused one of the changes on this page, so every edit on it was '
                    .'rolled back. Nothing on the website has changed.')
                ->danger()
                ->persistent()
                ->send();

            return;
        }

        // The per-model listeners already bust the page caches, but only for the
        // rows that fired an event. One explicit flush after COMMIT makes the
        // save correct whatever happened inside it.
        PageCache::flush();

        Notification::make()
            ->title(static::getNavigationLabel().' page saved')
            ->body('Your changes are live on the website.')
            ->success()
            ->send();

        if ($this->saveWarnings !== []) {
            Notification::make()
                ->title('One or two things need your attention')
                ->body(implode(' ', $this->saveWarnings))
                ->warning()
                ->persistent()
                ->send();
        }
    }

    /**
     * Create the row when the client has written something, update it when it
     * exists, and remove it once every field has been cleared — so an emptied
     * band disappears from the page instead of rendering as blank space.
     */
    protected function saveScopedRecord(PageBlock $block, array $values): void
    {
        // A block may show only some of the row's columns — the Team hero shows 5
        // of hero_sections' 11, and most copy bands show 3 of page_sections' 11.
        // Columns this block never rendered belong to whoever does render them.
        $values = Arr::only($values, $block->fieldNames());

        $record = $block->query()->first();

        // Toggles default to false rather than "empty", so they must not by
        // themselves keep an otherwise blank band alive.
        $written = collect($values)
            ->reject(fn ($value, $key) => $key === 'is_active')
            ->contains(fn ($value) => filled($value));

        if ($written) {
            $record
                ? $record->update($values)
                : $block->model::query()->create([...$block->scope, ...$values]);

            return;
        }

        if (! $record) {
            return;
        }

        // The client emptied everything this block shows. Clear exactly those
        // columns — the row only disappears once it has nothing left to say.
        $record->fill($values);

        if ($this->stillHasContent($record, $block)) {
            $record->save();

            return;
        }

        $record->delete();
    }

    /** Does the row still carry content beyond the block's own (now blank) fields? */
    protected function stillHasContent(Model $record, PageBlock $block): bool
    {
        $bookkeeping = [
            $record->getKeyName(),
            'sort_order',
            'is_active',
            'created_at',
            'updated_at',
            ...array_keys($block->scope),
        ];

        // attributesToArray(), not getAttributes(): casts turn an emptied JSON
        // column back into [] so filled() reads it as empty.
        return collect($record->attributesToArray())
            ->except($bookkeeping)
            ->contains(fn ($value) => filled($value));
    }

    protected function saveSingleton(PageBlock $block, array $values): void
    {
        $values = Arr::only($values, $block->fieldNames());

        if ($record = $block->model::query()->first()) {
            $record->update($values);

            return;
        }

        // Nothing typed on a fresh install — don't invent a blank course row
        // whose NOT NULL columns have nothing to offer.
        if (! collect($values)->contains(fn ($value) => filled($value))) {
            return;
        }

        // Let the column defaults apply rather than writing explicit NULLs into
        // price / currency / modules_count. Note the !== checks rather than
        // filled(), so an unticked toggle still survives.
        $block->model::query()->create(
            array_filter($values, fn ($value) => $value !== null && $value !== '')
        );
    }

    /**
     * Reconcile a repeater against the database: update rows that came back with
     * an id, create the ones without, drop rows the client removed, and rewrite
     * sort_order from the on-screen order.
     *
     * @param  array<int, array<string, mixed>>  $rows
     */
    protected function syncList(PageBlock $block, array $rows): void
    {
        // Plucked before the loop creates anything, so it is exactly the set of
        // rows this block owned when the page was submitted.
        $ownedIds = $block->query()->pluck((new $block->model)->getKeyName())->all();

        // An unscoped block is a window onto an entire table — products appear on
        // both the Home and the Shop editor. "The list came back empty" is a
        // plausible bug and an implausible instruction at that scale, so refuse it
        // rather than delete the catalogue in one submit.
        if ($rows === [] && $ownedIds !== [] && $block->isUnscoped()) {
            $this->saveWarnings[] = sprintf(
                'The "%s" list arrived empty, so its %d existing entries were left alone. '
                .'Remove them one at a time if you really meant to clear the list.',
                $block->label,
                count($ownedIds),
            );

            return;
        }

        $keptIds = [];

        foreach ($rows as $position => $row) {
            $id = $row['id'] ?? null;
            unset($row['id']);

            if ($block->mutate) {
                $row = ($block->mutate)($row);
            }

            $row = [...$block->scope, ...$row];

            if ($block->writesSortOrder) {
                $row['sort_order'] = $position;
            }

            foreach ($block->uniqueColumns as $column) {
                if (filled($row[$column] ?? null)) {
                    $row[$column] = $this->uniqueValue($block, $column, (string) $row[$column], $id);
                }
            }

            $existing = $id ? $block->model::query()->whereKey($id)->first() : null;

            if ($existing) {
                $existing->update($row);
                $keptIds[] = $existing->getKey();

                continue;
            }

            $keptIds[] = $block->model::query()->create($row)->getKey();
        }

        // Delete exactly the rows this block owned and no longer wants — never a
        // scope-shaped delete, which is empty (and so unbounded) for most lists.
        $staleIds = array_values(array_diff($ownedIds, $keptIds));

        if ($staleIds !== []) {
            // Deleted per model, not as one mass DELETE: a query-builder delete
            // never hydrates the rows, so it fires no `deleted` event and the
            // public page caches would keep serving the content just removed.
            $block->model::query()->whereKey($staleIds)->get()->each->delete();
        }
    }

    /**
     * Nudge a value until nothing else in the block's slice of the table uses it.
     *
     * Two products named the same — or one card cloned — used to abort the whole
     * page save with an integrity-constraint violation inside the transaction,
     * taking every other edit on the screen down with it.
     */
    protected function uniqueValue(PageBlock $block, string $column, string $value, int|string|null $ignoreId): string
    {
        $candidate = $value;
        $suffix = 1;

        // $block->scope, deliberately, not $block->query(): feature_cards is
        // unique per (section, slug) and page_sections per (page_slug,
        // section_key), which is exactly the scope — and a rowQuery narrowing
        // must not hide a colliding row from this check.
        while (
            $block->model::query()
                ->where($block->scope)
                ->where($column, $candidate)
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $candidate = $value.'-'.(++$suffix);
        }

        if ($candidate !== $value) {
            $this->saveWarnings[] = sprintf(
                'In "%s", the web address "%s" was already taken, so that entry was saved as "%s".',
                $block->label,
                $value,
                $candidate,
            );
        }

        return $candidate;
    }

    protected function getHeaderActions(): array
    {
        $route = static::publicRoute();

        if (! $route) {
            return [];
        }

        return [
            HeaderAction::make('viewLive')
                ->label('View live page')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => route($route))
                ->openUrlInNewTab(),
        ];
    }

    public function getSubheading(): ?string
    {
        return 'Every part of this page, in the order visitors see it. Open a band to edit it, then press Save changes.';
    }
}
