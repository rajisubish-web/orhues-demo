{{-- A dropdown drawn in the site theme instead of the browser's native list.

     The real <select> stays in the page (visually hidden), so forms post it
     and existing `change` listeners keep working; main.js initThemeSelects()
     mirrors the choice onto it and fires `change`.

     Params:
       $id           id of the real <select>; the trigger button is "{$id}-trigger"
       $options      [value => label]
       $selected     selected value (optional; defaults to the first option)
       $name         form field name (optional)
       $class        wrapper classes, e.g. width (optional)
       $triggerClass trigger look: pass the field/pill classes (optional)
       $invalid      true to mark the field invalid (optional) --}}
@php
    $options = collect($options);
    $selected = (string) ($selected ?? $options->keys()->first());
    if (! $options->has($selected)) {
        $selected = (string) $options->keys()->first();
    }
    $triggerClass = $triggerClass ?? 'h-11 rounded-[999px] border border-outline-variant/60 bg-white pl-5 pr-4 text-sm font-semibold';
@endphp
<div class="theme-select relative {{ $class ?? '' }}" data-theme-select>
<select id="{{ $id }}" @isset($name) name="{{ $name }}" @endisset class="sr-only" tabindex="-1" aria-hidden="true">
@foreach($options as $value => $label)
<option value="{{ $value }}" @selected((string) $value === $selected)>{{ $label }}</option>
@endforeach
</select>
<button type="button" id="{{ $id }}-trigger" class="ts-trigger flex w-full items-center justify-between gap-3 text-left text-on-surface transition-colors {{ $triggerClass }} {{ ($invalid ?? false) ? '!border-error' : '' }}" aria-haspopup="listbox" aria-expanded="false" aria-controls="{{ $id }}-list" @if($invalid ?? false) aria-invalid="true" @endif>
<span class="truncate" data-ts-label>{{ $options->get($selected) }}</span>
<span class="ts-caret material-symbols-outlined shrink-0 text-[20px] leading-none text-on-surface-variant" aria-hidden="true">{{ icon('expand_more') }}</span>
</button>
<ul id="{{ $id }}-list" class="ts-panel" role="listbox" tabindex="-1" aria-labelledby="{{ $id }}-trigger">
@foreach($options as $value => $label)
<li class="ts-option" role="option" data-value="{{ $value }}" aria-selected="{{ (string) $value === $selected ? 'true' : 'false' }}">
<span class="truncate">{{ $label }}</span>
<span class="material-symbols-outlined ts-check" aria-hidden="true">{{ icon('check') }}</span>
</li>
@endforeach
</ul>
</div>
