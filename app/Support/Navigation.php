<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

final class Navigation
{
    /**
     * Get the configured sidebar navigation groups.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function groups(): array
    {
        return config('navigation.groups', []);
    }

    /**
     * Resolve a navigation item or breadcrumb destination to a URL.
     *
     * @param  array<string, mixed>  $item
     */
    public static function url(array $item): ?string
    {
        if (! empty($item['route']) && Route::has($item['route'])) {
            return route($item['route']);
        }

        if (! empty($item['url'])) {
            return Str::startsWith($item['url'], ['http://', 'https://'])
                ? $item['url']
                : url($item['url']);
        }

        return null;
    }

    /**
     * Determine whether a navigation item matches the current route.
     *
     * @param  array<string, mixed>  $item
     */
    public static function isActive(array $item): bool
    {
        if (! empty($item['match'])) {
            return request()->routeIs($item['match']);
        }

        if (! empty($item['route']) && Route::has($item['route'])) {
            return request()->routeIs($item['route']);
        }

        return false;
    }

    /**
     * Determine whether any item inside a group is active.
     *
     * @param  array<string, mixed>  $group
     */
    public static function isActiveGroup(array $group): bool
    {
        foreach ($group['items'] ?? [] as $item) {
            if (self::isActive($item)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Flatten all navigation items, useful for header-based layouts.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function items(): array
    {
        return collect(self::groups())
            ->flatMap(fn (array $group): array => $group['items'] ?? [])
            ->values()
            ->all();
    }

    /**
     * Get the items suitable for the header navigation. Falls back to every
     * item when no item is explicitly marked as primary.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function primaryItems(): array
    {
        $items = collect(self::items())
            ->filter(fn (array $item): bool => (bool) ($item['primary'] ?? false))
            ->values()
            ->all();

        return $items !== [] ? $items : self::items();
    }

    /**
     * Build the breadcrumb trail for the current route.
     *
     * @return array<int, array{label: string, url: string|null}>
     */
    public static function breadcrumbs(): array
    {
        $routeName = request()->route()?->getName();

        $configured = config('navigation.breadcrumbs', []);
        $trail = is_array($configured) ? ($configured[$routeName] ?? null) : null;

        if ($trail === null) {
            $trail = self::breadcrumbsFromNavigation($routeName);
        }

        $items = [];

        foreach (is_iterable($trail) ? $trail : [] as $item) {
            if (! is_array($item) || ! isset($item['label'])) {
                continue;
            }

            $items[] = [
                'label' => (string) $item['label'],
                'url' => self::url($item),
            ];
        }

        $crumbs = [];

        if ($routeName !== 'dashboard' && ! self::trailContainsDashboard($items)) {
            $crumbs[] = [
                'label' => 'Dashboard',
                'url' => route('dashboard'),
            ];
        }

        foreach ($items as $item) {
            $crumbs[] = $item;
        }

        if ($crumbs !== []) {
            $last = array_pop($crumbs);

            $crumbs[] = [
                'label' => $last['label'],
                'url' => null,
            ];
        }

        return $crumbs;
    }

    /**
     * Build a fallback trail from the active navigation item.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function breadcrumbsFromNavigation(?string $routeName): array
    {
        foreach (self::items() as $item) {
            if (self::isActive($item)) {
                return [[
                    'label' => (string) $item['label'],
                    'route' => $item['route'] ?? null,
                    'url' => $item['url'] ?? null,
                ]];
            }
        }

        $label = $routeName
            ? Str::headline(Str::afterLast($routeName, '.'))
            : 'Overview';

        return [['label' => $label]];
    }

    /**
     * @param  array<int, array{label: string, url: string|null}>  $items
     */
    private static function trailContainsDashboard(array $items): bool
    {
        return ($items[0]['label'] ?? null) === 'Dashboard';
    }
}
