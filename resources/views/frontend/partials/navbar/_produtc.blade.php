<li class="relative parent-parent-menu-item">
    @php
        $locale = request()->route('locale') ?? session('locale') ?? app()->getLocale();
        $collectionsMenu = $collections
            ?? \App\Models\Frontend\Collections\Collection::query()
                ->with(['brand'])
                ->active()
                ->ordered()
                ->get();
    @endphp

    <a href="#" class="home-link">{{ __('ui.products') }}</a>
    <ul
        class="sub-menu lg:absolute z-50 lg:top-full lg:left-0 lg:min-w-[260px]
               lg:invisible lg:transition-all lg:bg-white lg:dark:bg-title
               lg:py-[15px] lg:pr-[30px] max-h-[70vh] overflow-y-auto">

        @forelse($collectionsMenu as $collection)
            @php
                $brandName = $collection->brand?->display_name ?? $collection->brand?->name_translated ?? '';
                $collectionName = $collection->display_name ?? $collection->name_translated ?? '';
                $title = trim($brandName . ' ' . $collectionName);
                $slug = $collection->slug_translated ?? data_get($collection->slug, $locale) ?? data_get($collection->slug, 'tr');
                $url = $slug
                    ? route('collections.show', ['locale' => $locale, 'collection' => $slug])
                    : '#';
            @endphp

            <li>
                <a href="{{ $url }}" class="sub-menu-item">
                    {{ $title !== '' ? $title : ('Koleksiyon #' . $collection->id) }}
                </a>
            </li>
        @empty
            <li>
                <span class="sub-menu-item opacity-60">
                    {{ __('ui.no_products_available') }}
                </span>
            </li>
        @endforelse
    </ul>
</li>
