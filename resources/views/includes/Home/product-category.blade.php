@foreach ($categories as $cat)

    {{-- ✔ Ürün + details olmayan kategorileri gösterme --}}
    @if(($cat->products_with_details_count ?? 0) == 0)
        @continue
    @endif

    @php
        $locale = app()->getLocale();

        // 1) Kategori görseli
        if (!empty($cat->image)) {
            $image = asset($cat->image);
        } else {
            $firstProduct = $cat->products->first();
            $detail = $firstProduct?->details->first();
            $image = $detail?->image_url
                ?? asset('assets/img/home-v1/pdct-cgry-01.jpg');
        }

        // 2) Başlık (multilang güvenli)
        if (!empty($cat->name_translated)) {
            $title = $cat->name_translated;
        } else {
            if (is_array($cat->name)) {
                $title = $cat->name[$locale]
                    ?? $cat->name['tr']
                    ?? reset($cat->name)
                    ?? '';
            } else {
                $title = (string) $cat->name;
            }
        }

        // 3) slug çözümü (multilang güvenli)
        if (is_array($cat->slug)) {
            $slug = $cat->slug[$locale]
                ?? $cat->slug['tr']
                ?? reset($cat->slug);
        } else {
            $slug = $cat->slug;
        }

        // 4) route segment
        $segment = config('locales.route_segments.category.' . $locale);

        // 5) url
        $url = route('category.show', [
            'locale' => $locale,
            'segment' => $segment,
            'slug' => $slug
        ]);

        // 6) ürün sayısı
        $count = $cat->products_with_details_count ?? 0;
    @endphp

    <a class="relative block" href="{{ $url }}">

        <img class="w-full object-cover" src="{{ $image }}" alt="{{ $title }}">

        <div class="absolute bottom-7 left-0 px-5 transform w-full flex justify-start">
            <div class="p-[15px] bg-white dark:bg-title w-auto">
                <span class="md:text-xl text-primary font-medium leading-none">
                    {{ $count }} {{ __('auth.items') }}
                </span>

                <h4 class="text-xl md:text-2xl mt-[10px] font-semibold leading-[1.5]">
                    {{ $title }}
                </h4>
            </div>
        </div>

    </a>

@endforeach
