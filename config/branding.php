<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Identity
    |--------------------------------------------------------------------------
    |
    | These values are the single source of truth for the application shell's
    | branding. Blade components, layouts and the document head read from
    | this file instead of hardcoding names or asset paths.
    |
    */

    'name' => env('APP_NAME', 'Smart Technologies'),

    /*
    |--------------------------------------------------------------------------
    | Logo Assets
    |--------------------------------------------------------------------------
    |
    | Set these to the public path of an approved Smart Technologies logo.
    | When null, the application falls back to the built-in brand mark.
    |
    */

    'logo' => null,

    'logo_dark' => null,

    'favicon' => '/favicon.svg',

    'apple_touch_icon' => '/apple-touch-icon.png',

    /*
    |--------------------------------------------------------------------------
    | Brand Palette
    |--------------------------------------------------------------------------
    |
    | Mirrors the design tokens declared in resources/css/app.css. Keep these
    | in sync when the brand palette is updated.
    |
    */

    'colors' => [
        'red' => '#BF121D',
        'teal' => '#238DA4',
        'black' => '#111111',
        'white' => '#FFFFFF',
    ],

    /*
    |--------------------------------------------------------------------------
    | Document Metadata
    |--------------------------------------------------------------------------
    */

    'meta' => [
        'description' => 'Smart Technologies administration foundation.',
        'theme_color' => '#111111',
    ],

];
