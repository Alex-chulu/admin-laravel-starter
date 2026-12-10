@php
    $appName = config('branding.name');
    $favicon = config('branding.favicon');
    $appleTouchIcon = config('branding.apple_touch_icon');
@endphp

<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' - '.$appName : $appName }}
</title>

<meta name="description" content="{{ config('branding.meta.description') }}">
<meta name="theme-color" content="{{ config('branding.meta.theme_color') }}">

@if ($favicon)
    <link rel="icon" href="{{ $favicon }}" type="image/svg+xml">
@endif

@if ($appleTouchIcon)
    <link rel="apple-touch-icon" href="{{ $appleTouchIcon }}">
@endif

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
