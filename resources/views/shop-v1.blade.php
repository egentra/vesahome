@extends('layouts.main')

@section('title', 'Shop')

@section('content')

    @php
        /** @var \App\Models\Frontend\Collections\Collection|null $currentCollection */
        $collectionSlug = $collectionSlug ?? request('collection');
        $collectionName = isset($currentCollection)
            ? ($currentCollection->display_name ?? $currentCollection->name_translated ?? null)
            : null;
    @endphp



    <!-- Banner Start -->
    <div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
        style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
        <div class="text-center w-full">
            <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center">
                {{ $collectionName ?: __('auth.shop') }}
            </h2>
            <ul
                class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white mt-3 md:mt-4">
                <li><a href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ $collectionName ?: __('auth.shop') }}</li>
            </ul>
        </div>
    </div>
    <!-- Banner End -->


    <!-- Shop Section Start -->
    <div class="s-py-100">
        <div class="container-fluid">

            <!-- Filters Header -->
            <div
                class="flex items-start justify-between gap-8 max-w-[1720px] mx-auto flex-col lg:flex-row border-b border-bdr-clr dark:border-bdr-clr-drk pb-8 md:pb-[50px]">

                <!-- Categories -->
                <div class="w-full lg:w-auto">
                    <h4 class="font-medium leading-none text-xl sm:text-2xl mb-5 sm:mb-6">
                        {{ __('auth.choose_category') }}
                    </h4>

                    @php $visibleCategories = $categories->shuffle()->take(5); @endphp

                    <div class="flex flex-wrap gap-[10px] md:gap-[15px]">

                        @forelse($visibleCategories as $category)

                            <a class="btn btn-theme-outline btn-sm shop1-button"
                                href="{{ route('shop-v1', ['locale' => app()->getLocale()]) }}?category={{ $category->slug[app()->getLocale()] ?? $category->slug['tr'] }}@if($collectionSlug)&collection={{ $collectionSlug }}@endif"
                                data-text="{{ $category->name }}">

                                <span>{{ $category->name }}</span>

                            </a>

                        @empty
                            <span class="text-gray-500">No categories found</span>
                        @endforelse

                    </div>
                </div>


                @php
                    $locale = app()->getLocale();

                    if ($locale === 'tr') {
                        $currency = '₺';
                    } elseif (in_array($locale, ['de', 'fr', 'it', 'es', 'pl'])) {
                        $currency = '€';
                    } else {
                        $currency = '$';
                    }
                @endphp


                <!-- Price Range & Brand Filters -->
                <div class="w-full lg:max-w-[560px] grid md:grid-cols-2 gap-8">

                    <!-- PRICE FILTER -->
                    <div>

                        <h4 class="font-medium leading-none text-xl sm:text-2xl mb-6">
                            {{ __('auth.price_range') }}
                        </h4>

                        <form method="GET" action="{{ url(app()->getLocale() . '/products') }}">
                            @if($collectionSlug)
                                <input type="hidden" name="collection" value="{{ $collectionSlug }}">
                            @endif
                            @if(request('brand'))
                                <input type="hidden" name="brand" value="{{ request('brand') }}">
                            @endif
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif

                            <div class="flex flex-col gap-4">

                                <!-- MIN -->
                                <div
                                    class="border border-title dark:border-white-light flex items-center px-4 py-[10px] gap-2">

                                    <span class="text-title dark:text-white font-medium">
                                        Min
                                    </span>

                                    <span class="text-title dark:text-white font-medium">
                                        {{ $currency }}
                                    </span>

                                    <input name="min_price" type="number" placeholder="0" value="{{ request('min_price') }}"
                                        class="flex-1 bg-transparent outline-none text-title dark:text-white font-medium" />

                                </div>


                                <!-- MAX -->
                                <div
                                    class="border border-title dark:border-white-light flex items-center px-4 py-[10px] gap-2">

                                    <span class="text-title dark:text-white font-medium">
                                        Max
                                    </span>

                                    <span class="text-title dark:text-white font-medium">
                                        {{ $currency }}
                                    </span>

                                    <input name="max_price" type="number" placeholder="10000"
                                        value="{{ request('max_price') }}"
                                        class="flex-1 bg-transparent outline-none text-title dark:text-white font-medium" />

                                </div>

                            </div>


                            <button type="submit" class="btn btn-outline mt-5 w-full">
                                {{ __('ui.filter') }}
                            </button>

                        </form>

                    </div>



                    <!-- BRAND FILTER -->
                    <div>

                        <h4 class="font-medium leading-none text-xl sm:text-2xl mb-6">
                            {{ __('auth.choose_brand') }}
                        </h4>

                        <form method="GET" action="{{ url(app()->getLocale() . '/products') }}">
                            @if($collectionSlug)
                                <input type="hidden" name="collection" value="{{ $collectionSlug }}">
                            @endif
                            @if(request('min_price'))
                                <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                            @endif
                            @if(request('max_price'))
                                <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                            @endif
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif

                            <select name="brand" class="outline-select small-select w-full" onchange="this.form.submit()">

                                <option value="">
                                    {{ __('ui.select_brand') }}
                                </option>

                                @foreach($brands as $brand)

                                    <option value="{{ $brand->slug }}" {{ request('brand') === $brand->slug ? 'selected' : '' }}>

                                        {{ $brand->name_translated }}

                                    </option>

                                @endforeach

                            </select>

                        </form>

                    </div>

                </div>

            </div>

            <!-- Products Grid -->
            <div class="max-w-[1720px] mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-8 pt-8 md:pt-[50px]"
                data-aos="fade-up" data-aos-delay="200">

                @forelse($products as $product)
                            @php
                                $detail = $product->details->first();
                                $image = $detail->image_url ?? asset('assets/img/gallery/product-detls/product-01.jpg');
                                $price = number_format(optional($detail)->price ?? 0, 2);
                                $discountPrice = optional($detail)->discount_price ? number_format($detail->discount_price, 2) : null;
                            @endphp

                            <div class="product-card group relative">
                                <div class="relative overflow-hidden">
                                    <img src="{{ $image }}" alt="{{ $product->name_translated }}"
                                        class="w-full transition-transform duration-500 group-hover:scale-105">

                                    @if($discountPrice)
                                        <span
                                            class="absolute top-4 left-4 bg-primary text-white text-sm px-3 py-1 rounded">{{ __('auth.sale') }}</span>
                                    @endif

                                    <a href="{{ route('product.show', [
                        'locale' => app()->getLocale(),
                        'segment' => config('locales.route_segments.product.' . app()->getLocale()),
                        'product' => $product->slug_translated
                    ]) }}"
                                        class="absolute inset-0 z-[20] bg-black/40 text-white opacity-0 group-hover:opacity-100
                                                                                    transition-all duration-300 flex items-center justify-center text-lg font-medium">
                                        {{ __('auth.detail') }}
                                    </a>


                                </div>

                                <div class="pt-4 text-center">
                                    <h3 class="text-lg font-medium text-title dark:text-white leading-none">
                                        <a href="{{ route('product.show', [
                        'locale' => app()->getLocale(),
                        'segment' => config('locales.route_segments.product.' . app()->getLocale()),
                        'product' => $product->slug_translated
                    ]) }}">
                                            {{ $product->name_translated }}
                                        </a>
                                    </h3>

                                    <div class="mt-2">
                                        @php
                                            $symbol = $detail?->getCurrencySymbol() ?? '₺';
                                        @endphp

                                        @if($discountPrice)
                                            <span class="text-primary text-xl font-semibold">
                                                {{ $discountPrice }} {{ $symbol }}
                                            </span>
                                            <span class="line-through text-gray-400 ml-2">
                                                {{ $price }} {{ $symbol }}
                                            </span>
                                        @else
                                            <span class="text-primary text-xl font-semibold">
                                                {{ $price }} {{ $symbol }}
                                            </span>
                                        @endif
                                    </div>


                                </div>
                            </div>
                @empty
                    <p class="col-span-full text-center text-gray-500 text-lg mt-10">No products found.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($products->hasPages())
                <div class="mt-16 flex justify-center">
                    <nav role="navigation" aria-label="Pagination Navigation" class="inline-flex items-center gap-2">

                        {{-- Previous Page Link --}}
                        @if ($products->onFirstPage())
                            <span class="px-4 py-2 rounded-full border border-bdr-clr text-gray-400 cursor-not-allowed select-none">
                                ‹
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" rel="prev"
                                class="px-4 py-2 rounded-full border border-bdr-clr dark:border-bdr-clr-drk hover:bg-primary hover:text-white text-title dark:text-white transition duration-200">
                                ‹
                            </a>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($products->links()->elements[0] ?? [] as $page => $url)
                            @if ($page == $products->currentPage())
                                <span class="px-4 py-2 rounded-full bg-primary text-white font-semibold shadow-md">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-4 py-2 rounded-full border border-bdr-clr dark:border-bdr-clr-drk hover:bg-primary hover:text-white text-title dark:text-white transition duration-200">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" rel="next"
                                class="px-4 py-2 rounded-full border border-bdr-clr dark:border-bdr-clr-drk hover:bg-primary hover:text-white text-title dark:text-white transition duration-200">
                                ›
                            </a>
                        @else
                            <span class="px-4 py-2 rounded-full border border-bdr-clr text-gray-400 cursor-not-allowed select-none">
                                ›
                            </span>
                        @endif

                    </nav>
                </div>
            @endif

        </div>
    </div>
    <!-- Shop End -->

    @include('includes.Home.popup')

@endsection


@push('scripts')
    <script>
        (function () {
            // Elemanlar
            const popup = document.getElementById('quickViewPopup');
            const closeBtn = document.getElementById('closeQuickView');
            const nameEl = document.getElementById('quickViewName');
            const catEl = document.getElementById('quickViewCategory');
            const priceEl = document.getElementById('quickViewPrice');
            const oldPriceEl = document.getElementById('quickViewOldPrice');
            const descEl = document.getElementById('quickViewDescription');
            const imgsEl = document.getElementById('quickViewImages');

            if (!popup || !closeBtn || !nameEl) {
                console.warn('QuickView: popup DOM bulunamadı.');
                return;
            }

            // Delegation: grid içindeki tüm butonlar için
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.quick-view-btn');
                if (!btn) return;

                e.preventDefault();
                e.stopPropagation();

                try {
                    // data-product'ı al ve parse et
                    const raw = btn.getAttribute('data-product') || '{}';
                    const data = JSON.parse(raw);

                    // Alanları doldur
                    nameEl.textContent = data.name || '';
                    catEl.textContent = data.category || '';
                    priceEl.textContent = (data.discount_price || data.price)
                        ? (data.discount_price || data.price) + ' ₺' : '';
                    oldPriceEl.textContent = data.discount_price ? (data.price + ' ₺') : '';
                    descEl.textContent = data.description || '';

                    // Görseller
                    imgsEl.innerHTML = '';
                    (data.images || []).forEach(function (src) {
                        if (typeof src === 'object' && src && src.url) src = src.url;
                        if (src) {
                            imgsEl.insertAdjacentHTML('beforeend',
                                '<img src="' + src + '" class="w-32 h-32 object-cover rounded-md" alt="">');
                        }
                    });

                    // Aç
                    popup.classList.remove('hidden');
                } catch (err) {
                    console.error('QuickView parse error:', err, '\nRAW:', btn.getAttribute('data-product'));
                }
            });

            // Kapatma
            closeBtn.addEventListener('click', function () { popup.classList.add('hidden'); });
            popup.addEventListener('click', function (e) { if (e.target === popup) popup.classList.add('hidden'); });
        })();
    </script>

@endpush
