<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Sidebar Navigation
    |--------------------------------------------------------------------------
    |
    | Navigation is configuration-driven so the shell can be reused across
    | applications without editing individual pages. Each item supports:
    |
    | - label     (required) The visible navigation label.
    | - route     A named Laravel route.
    | - url       A URL, used when no route name is available.
    | - match     An optional route pattern used to resolve the active state.
    | - icon      A Flux icon name.
    | - badge     Optional badge text.
    | - external  Open the destination in a new browser tab.
    | - primary   Include the item in the header-based layout navigation.
    |
    | Groups may be marked expandable with an optional icon, which Flux turns
    | into a disclosure group and a fly-out menu in collapsed sidebar mode.
    |
    */

    'groups' => [

        /*
         * A group without a heading renders its items directly in the
         * sidebar, which keeps them accessible in collapsed icon-only mode.
         */
        [
            'items' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'dashboard',
                    'match' => 'dashboard',
                    'icon' => 'home',
                    'primary' => true,
                ],
            ],
        ],

        [
            'heading' => 'Account',
            'icon' => 'cog-6-tooth',
            'expandable' => true,
            'expanded' => true,
            'items' => [
                [
                    'label' => 'Profile',
                    'route' => 'profile.edit',
                    'match' => 'profile.*',
                    'icon' => 'user-circle',
                ],
                [
                    'label' => 'Security',
                    'route' => 'security.edit',
                    'match' => 'security.*',
                    'icon' => 'shield-check',
                ],
                [
                    'label' => 'Appearance',
                    'route' => 'appearance.edit',
                    'match' => 'appearance.*',
                    'icon' => 'swatch',
                ],
            ],
        ],

        [
            'heading' => 'Resources',
            'icon' => 'book-open',
            'expandable' => true,
            'expanded' => true,
            'items' => [
                [
                    'label' => 'Documentation',
                    'url' => 'https://laravel.com/docs',
                    'icon' => 'book-open-text',
                    'external' => true,
                    'primary' => true,
                ],
                [
                    'label' => 'Repository',
                    'url' => 'https://github.com/Alex-chulu/admin-laravel-starter',
                    'icon' => 'folder-git-2',
                    'external' => true,
                    'primary' => true,
                ],
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Breadcrumbs
    |--------------------------------------------------------------------------
    |
    | Explicit trails are keyed by route name. The final entry is treated as
    | the current page and rendered without a link. Routes not listed here
    | fall back to the matching navigation item.
    |
    */

    'breadcrumbs' => [

        'dashboard' => [
            ['label' => 'Dashboard'],
        ],

        'profile.edit' => [
            ['label' => 'Settings', 'route' => 'profile.edit'],
            ['label' => 'Profile'],
        ],

        'security.edit' => [
            ['label' => 'Settings', 'route' => 'profile.edit'],
            ['label' => 'Security'],
        ],

        'appearance.edit' => [
            ['label' => 'Settings', 'route' => 'profile.edit'],
            ['label' => 'Appearance'],
        ],

    ],

];
