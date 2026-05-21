@php
    $currentPath = '/' . ltrim(request()->path(), '/');
@endphp

<div class="admin-quick-menu">
    @foreach ($links as $link)
        @php
            $linkPath = '/' . ltrim(parse_url($link['url'], PHP_URL_PATH) ?? '/', '/');
            $isActive = $linkPath === '/'
                ? $currentPath === '/'
                : str($currentPath)->startsWith($linkPath);
        @endphp

        <a
            href="{{ $link['url'] }}"
            @class([
                'admin-quick-menu-link',
                'is-active' => $isActive,
            ])
        >
            <x-filament::icon :icon="$link['icon']" class="admin-quick-menu-icon" />
            <span>{{ $link['label'] }}</span>
        </a>
    @endforeach
</div>
