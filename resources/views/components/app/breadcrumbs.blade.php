@props([
    'items' => null,
])

@php
    $trail = $items ?? \App\Support\Navigation::breadcrumbs();

    $trail = collect($trail)
        ->map(function (mixed $item): array {
            if (is_array($item)) {
                return [
                    'label' => $item['label'] ?? '',
                    'url' => \App\Support\Navigation::url($item),
                ];
            }

            return ['label' => (string) $item, 'url' => null];
        })
        ->filter(fn (array $item): bool => filled($item['label']))
        ->values()
        ->all();
@endphp

@if ($trail !== [])
    <nav {{ $attributes->class('flex min-w-0 items-center') }} aria-label="{{ __('Breadcrumb') }}">
        <flux:breadcrumbs class="min-w-0">
            @foreach ($trail as $item)
                <flux:breadcrumbs.item
                    :href="$item['url']"
                    :aria-current="$loop->last ? 'page' : null"
                    class="{{ $loop->last ? 'truncate' : 'whitespace-nowrap' }}"
                >
                    {{ __($item['label']) }}
                </flux:breadcrumbs.item>
            @endforeach
        </flux:breadcrumbs>
    </nav>
@endif
