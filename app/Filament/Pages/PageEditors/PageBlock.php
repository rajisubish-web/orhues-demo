<?php

namespace App\Filament\Pages\PageEditors;

use Closure;
use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Builder;

/**
 * One editable band of a public page, as it appears in the admin.
 *
 * A page editor declares an ordered list of these; the base page turns them
 * into form sections (form()), loads their current values (mount()) and writes
 * them back (save()). Nothing else in the editor knows about tables or columns.
 */
class PageBlock
{
    public const TYPE_HERO = 'hero';

    public const TYPE_SECTION = 'section';

    public const TYPE_REPEATER = 'repeater';

    public const TYPE_SINGLETON = 'singleton';

    public const TYPE_SETTINGS = 'settings';

    /**
     * @param  string  $type  one of the TYPE_* constants
     * @param  string  $statePath  dotted key under $data, e.g. "section.who_we_are"
     * @param  array  $schema  Filament form components for this block
     * @param  class-string|null  $model  Eloquent model this block reads/writes
     * @param  array<string, mixed>  $scope  columns identifying the block's rows, e.g. ['section' => 'home_benefits']
     * @param  array<string, string>  $settingKeys  site_settings key => type, for a TYPE_SETTINGS block
     * @param  array<string, mixed>  $defaults  values to show when the row does not exist yet
     * @param  Closure|null  $mutate  fn (array $row): array — normalise a repeater row before saving
     * @param  array<int, string>  $uniqueColumns  columns the table indexes uniquely, e.g. products.slug
     * @param  Closure|null  $rowQuery  fn (Builder $q): Builder — narrow the rows this block owns
     * @param  bool  $isFallback  true when another block on the same page feeds the
     *                            same slot and wins — the Contact page prefers its
     *                            page_sections header over the hero_sections row, so
     *                            editing this block only shows when the other is
     *                            blank. Declared rather than inferred so the
     *                            round-trip test can tell "shadowed" from "broken".
     */
    public function __construct(
        public string $type,
        public string $statePath,
        public string $label,
        public array $schema = [],
        public ?string $model = null,
        public array $scope = [],
        public ?string $description = null,
        public ?string $icon = null,
        public array $settingKeys = [],
        public array $defaults = [],
        public bool $writesSortOrder = true,
        public ?Closure $mutate = null,
        public array $uniqueColumns = [],
        public ?Closure $rowQuery = null,
        public bool $isFallback = false,
    ) {
        // Every "slug" column in this project is unique somewhere, so default the
        // declaration rather than making each editor remember to pass it.
        if ($this->uniqueColumns === [] && in_array('slug', $this->fieldNames(), true)) {
            $this->uniqueColumns = ['slug'];
        }
    }

    public function isList(): bool
    {
        return $this->type === self::TYPE_REPEATER;
    }

    /**
     * The columns this block actually puts on screen.
     *
     * A block routinely renders a subset of its table — the Team hero shows 5 of
     * hero_sections' 11 columns — and everything it does not render belongs to
     * whoever does. Saving must not touch those.
     *
     * @return array<int, string>
     */
    public function fieldNames(): array
    {
        return array_values(array_map(
            fn (Field $field): string => $field->getName(),
            array_filter($this->schema, fn ($component): bool => $component instanceof Field),
        ));
    }

    /** The rows this block owns — never "the whole table" by accident. */
    public function query(): Builder
    {
        $query = $this->model::query()->where($this->scope);

        return $this->rowQuery ? (($this->rowQuery)($query) ?? $query) : $query;
    }

    /** True when the block is a window onto an entire table rather than a slice of one. */
    public function isUnscoped(): bool
    {
        return $this->scope === [] && $this->rowQuery === null;
    }
}
