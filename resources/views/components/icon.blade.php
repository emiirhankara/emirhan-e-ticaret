@php
    $icon = $icon ?? ($name ?? 'placeholder');
    $c = $class ?? 'h-5 w-5';
    $stroke = $stroke ?? 'currentColor';
    // helper closure to print svg with classes and use local $stroke
    $svg = function ($path, $c, $attrs = '') use ($stroke) {
        return '<svg xmlns="http://www.w3.org/2000/svg" class="' .
            e($c) .
            '" fill="none" viewBox="0 0 24 24" stroke="' .
            e($stroke) .
            '" ' .
            $attrs .
            '><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="' .
            e($path) .
            '"/></svg>';
    };
@endphp

@switch($icon)
    @case('users')
        {!! $svg('M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-6a4 4 0 11-8 0 4 4 0 018 0z', $c) !!}
    @break

    @case('products')
        {!! $svg('M3 7l9-4 9 4-9 4-9-4z M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7', $c) !!}
    @break

    @case('partners')
        {!! $svg('M8 7a4 4 0 100-8 4 4 0 000 8zm8 0a4 4 0 100-8 4 4 0 000 8z M2 21a6 6 0 0112 0', $c) !!}
    @break

    @case('orders')
        {!! $svg('M3 3h18v4H3V3zm0 7h18v11a1 1 0 01-1 1H4a1 1 0 01-1-1V10z', $c) !!}
    @break

    @case('categories')
        {!! $svg('M4 6h16M4 12h16M4 18h16', $c) !!}
    @break

    @case('messages')
        {!! $svg('M21 8a2 2 0 00-2-2H7l-4 4v6a2 2 0 002 2h14a2 2 0 002-2V8z M7 8v6', $c) !!}
    @break

    @case('settings')
        {!! $svg(
            'M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 4a6.97 6.97 0 00-.6-2.56l2.04-1.57-2-3.46-2.4.96A6.99 6.99 0 0012 3a6.99 6.99 0 00-6.98 5.37l-2.4-.96-2 3.46 2.04 1.57c-.31.83-.31 1.72 0 2.55L1.66 16.9l2 3.46 2.4-.96A6.99 6.99 0 0012 21a6.99 6.99 0 006.98-5.37l2.4.96 2-3.46-2.04-1.57c.31-.83.31-1.72 0-2.55z',
            $c,
        ) !!}
    @break

    @case('bag')
        {!! $svg('M6 2l1 2h10l1-2M6 6h12v14a2 2 0 01-2 2H8a2 2 0 01-2-2V6z M9 10a3 3 0 016 0', $c) !!}
    @break

    @case('globe')
        {!! $svg('M12 2a10 10 0 100 20 10 10 0 000-20zm0 0v20M2 12h20M4.93 4.93l14.14 14.14M19.07 4.93L4.93 19.07', $c) !!}
    @break

    @case('crown')
        {!! $svg('M6 8l2.5-4L12 8l3.5-4L18 8l-3 10H9L6 8z', $c) !!}
    @break

    @default
        {!! $svg('M12 12v.01', $c) !!}
@endswitch
