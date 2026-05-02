@php
    $menuItems = collect(json_decode(json_encode($items ?? []), true))->filter()->values();
    $locale = request()->route('locale') ?? session('locale') ?? app()->getLocale() ?? config('locales.fallback', 'tr');
    $segment = config('locales.route_segments.category.' . $locale) ?? 'category';

    $parentCount = $menuItems->count();
    $desktopColumnsClass = match (true) {
        $parentCount >= 60 => 'lg:columns-5',
        $parentCount >= 40 => 'lg:columns-4',
        $parentCount >= 22 => 'lg:columns-3',
        $parentCount >= 10 => 'lg:columns-2',
        default => 'lg:columns-1',
    };
@endphp

<li class="relative parent-parent-menu-item">
    <a href="javascript:void(0)" class="home-link">{{ __('ui.carpet_models') }}</a>

    <ul
        class="sub-menu lg:absolute z-50 lg:top-full lg:left-0 lg:min-w-[820px] lg:max-w-[1080px]
               lg:invisible lg:transition-all lg:bg-white lg:dark:bg-title lg:py-[18px] lg:px-[24px]
               {{ $desktopColumnsClass }} lg:gap-x-10
               max-h-[72vh] overflow-y-auto">

        @forelse($menuItems as $parent)
            @php
                $parentSlug = is_array($parent['slug'] ?? null)
                    ? ($parent['slug'][$locale] ?? $parent['slug']['tr'] ?? reset($parent['slug']))
                    : ($parent['slug'] ?? null);

                $parentName = is_array($parent['name'] ?? null)
                    ? ($parent['name'][$locale] ?? $parent['name']['tr'] ?? reset($parent['name']))
                    : ($parent['name'] ?? '');

                $parentUrl = $parentSlug
                    ? route('category.show', [
                        'locale' => $locale,
                        'segment' => $segment,
                        'slug' => $parentSlug,
                    ])
                    : 'javascript:void(0)';

                $children = collect($parent['children'] ?? [])->values();
            @endphp

            <li class="parent-menu-item lg:mb-3"
                style="break-inside: avoid; -webkit-column-break-inside: avoid; page-break-inside: avoid;">
                <a href="{{ $parentUrl }}" class="sub-menu-item font-semibold">
                    {{ $parentName }}
                </a>

                @if($children->isNotEmpty())
                    <ul class="mt-1 pl-3 space-y-1 pb-1 pr-2">
                        @foreach($children as $child)
                            @php
                                $childSlug = is_array($child['slug'] ?? null)
                                    ? ($child['slug'][$locale] ?? $child['slug']['tr'] ?? reset($child['slug']))
                                    : ($child['slug'] ?? null);

                                $childName = is_array($child['name'] ?? null)
                                    ? ($child['name'][$locale] ?? $child['name']['tr'] ?? reset($child['name']))
                                    : ($child['name'] ?? '');

                                $childUrl = $childSlug
                                    ? route('category.show', [
                                        'locale' => $locale,
                                        'segment' => $segment,
                                        'slug' => $childSlug,
                                    ])
                                    : 'javascript:void(0)';
                            @endphp

                            <li class="border-0 py-0">
                                <a href="{{ $childUrl }}" class="sub-menu-item text-sm opacity-85">
                                    - {{ $childName }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @empty
            <li>
                <span class="sub-menu-item opacity-60">Kategori bulunamadı.</span>
            </li>
        @endforelse
    </ul>
</li>
