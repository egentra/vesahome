@extends('layouts.main')

@section('title', $seo['title'] ?? $category->name_translated)
@section('meta_description', $seo['description'] ?? '')
@section('meta_keywords', is_array($seo['keywords'] ?? null) ? implode(',', $seo['keywords']) : ($seo['keywords'] ?? ''))

@section('content')
    @php
        $locale = app()->getLocale();
        $children = $category->children ?? collect();
        $hasProducts = isset($products) && $products->count() > 0;
        $intro = $category->description_translated ?: null;
        $seoText = $category->seo_description_translated ?: null;
        $sanitizeHtml = function ($html) {
            if (!$html) {
                return null;
            }

            // İçerikten gelen inline style'lar light mod okunurluğunu bozabiliyor.
            $clean = preg_replace('/\sstyle=("|\')(.*?)\1/isu', '', $html);
            $clean = preg_replace('/\sclass=("|\')(.*?)\1/isu', '', $clean);
            $clean = preg_replace('/\s(?:color|bgcolor)=("|\')(.*?)\1/isu', '', $clean);
            $clean = preg_replace('/<(\/?)font\b[^>]*>/iu', '<$1span>', $clean);

            return $clean;
        };
        $introHtml = $sanitizeHtml($intro);
        $seoTextHtml = $sanitizeHtml($seoText);
        $segmentCategory = config('locales.route_segments.category.' . $locale);
        $segmentProduct = config('locales.route_segments.product.' . $locale);
        $banner = !empty($seo['banner_image'] ?? null)
            ? asset('storage/' . $seo['banner_image'])
            : asset('assets/img/shortcode/breadcumb.jpg');
    @endphp

    <style>
        .category-rich-content, .category-rich-content * { color: inherit !important; }
        .category-rich-content *[style*="color"] { color: inherit !important; }
        .category-rich-content *[style*="background"] { background: transparent !important; }
        .category-rich-content h1,
        .category-rich-content h2,
        .category-rich-content h3,
        .category-rich-content h4,
        .category-rich-content h5,
        .category-rich-content h6 {
            color: #172430;
            font-weight: 700;
            margin-top: 1rem;
            margin-bottom: .6rem;
            line-height: 1.35;
        }
        .dark .category-rich-content h1,
        .dark .category-rich-content h2,
        .dark .category-rich-content h3,
        .dark .category-rich-content h4,
        .dark .category-rich-content h5,
        .dark .category-rich-content h6 {
            color: #ffffff;
        }
        .category-rich-content p,
        .category-rich-content li,
        .category-rich-content span {
            color: #111827 !important;
            line-height: 1.8;
        }
        .dark .category-rich-content p,
        .dark .category-rich-content li,
        .dark .category-rich-content span {
            color: #e5e7eb !important;
        }
        .category-rich-content ul,
        .category-rich-content ol {
            padding-left: 1.25rem;
            margin-top: .75rem;
            margin-bottom: .75rem;
        }
        .category-rich-content a {
            color: #BB976D !important;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .dark .category-rich-content a { color: #d1b08a !important; }
    </style>

    <div class="relative overflow-hidden">
        <img src="{{ $banner }}" alt="{{ $category->name_translated }}"
            class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-title/70"></div>
        <div class="relative s-py-100">
            <div class="container">
                <div class="max-w-[1220px] mx-auto text-center text-white">
                    <h1 class="text-3xl md:text-5xl font-semibold leading-tight">
                        {{ $category->name_translated }}
                    </h1>
                    <ul
                        class="mt-5 flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white/90 flex-wrap">
                        <li><a class="hover:text-primary transition" href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
                        <li>/</li>
                        <li><a class="hover:text-primary transition" href="{{ url(app()->getLocale() . '/products') }}">{{ __('ui.products') }}</a></li>
                        <li>/</li>
                        <li class="text-primary">{{ $category->name_translated }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="s-py-100">
        <div class="container">
            <div class="max-w-[1220px] mx-auto">

                @if($introHtml)
                    <div class="rounded-xl border border-[#17243026] border-opacity-15 bg-white dark:bg-dark-secondary p-6 md:p-8 mb-8 shadow-sm">
                        <div class="mb-4 flex items-center gap-2">
                            <span class="inline-block w-2 h-2 rounded-full bg-primary"></span>
                            <h3 class="text-xl md:text-2xl font-semibold text-title dark:text-white m-0">
                                {{ $category->name_translated }}
                            </h3>
                        </div>
                        <div class="category-rich-content text-base md:text-lg text-[#111827] dark:text-gray-200 leading-relaxed">
                            {!! $introHtml !!}
                        </div>
                    </div>
                @endif

                <div class="grid lg:grid-cols-[300px_minmax(0,1fr)] gap-8 lg:gap-10">

                    <aside class="space-y-6">
                        @if($children->isNotEmpty())
                            <div class="rounded-xl border border-[#17243026] border-opacity-15 bg-white dark:bg-dark-secondary p-5 md:p-6 shadow-sm">
                                <h3 class="text-xl font-semibold text-title dark:text-white mb-4">
                                    {{ __('ui.sub_categories') }}
                                </h3>

                                <div class="space-y-2">
                                    @foreach($children as $child)
                                        @php
                                            $childSlug = is_array($child->slug ?? null)
                                                ? ($child->slug[$locale] ?? $child->slug['tr'] ?? reset($child->slug))
                                                : $child->slug;
                                        @endphp
                                        <a href="{{ route('category.show', ['locale' => $locale, 'segment' => $segmentCategory, 'slug' => $childSlug]) }}"
                                            class="group flex items-center justify-between rounded-lg border border-[#1724301a] dark:border-white/10 px-3 py-2.5 text-sm md:text-base
                                            text-[#172430] dark:text-white hover:bg-primary/10 hover:border-primary/40 hover:text-[#172430] dark:hover:text-white transition">
                                            <span class="font-medium">{{ $child->name_translated }}</span>
                                            <span class="text-primary group-hover:translate-x-0.5 transition-transform">›</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <form method="GET"
                            class="rounded-xl border border-[#17243026] border-opacity-15 bg-white dark:bg-dark-secondary p-5 md:p-6 shadow-sm">
                            <h3 class="text-xl font-semibold text-title dark:text-white mb-4">{{ __('ui.filter') }}</h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="text-sm text-title dark:text-white mb-1.5 block">Min {{ __('auth.price') }}</label>
                                    <input type="number" name="min_price" value="{{ request('min_price') }}"
                                        class="w-full h-11 bg-white dark:bg-title border border-[#E3E5E6] dark:border-white/10 p-3 rounded-lg outline-none focus:border-primary">
                                </div>
                                <div>
                                    <label class="text-sm text-title dark:text-white mb-1.5 block">Max {{ __('auth.price') }}</label>
                                    <input type="number" name="max_price" value="{{ request('max_price') }}"
                                        class="w-full h-11 bg-white dark:bg-title border border-[#E3E5E6] dark:border-white/10 p-3 rounded-lg outline-none focus:border-primary">
                                </div>
                                <button type="submit" class="btn btn-theme-solid w-full" data-text="{{ __('ui.filter') }}">
                                    <span>{{ __('ui.filter') }}</span>
                                </button>
                            </div>
                        </form>

                        @if($seoTextHtml)
                            <div class="rounded-xl border border-[#17243026] border-opacity-15 bg-white dark:bg-dark-secondary p-5 md:p-6 shadow-sm">
                                <div class="mb-3 flex items-center gap-2">
                                    <span class="inline-block w-2 h-2 rounded-full bg-primary"></span>
                                    <h3 class="text-xl font-semibold text-title dark:text-white m-0">
                                        {{ $category->name_translated }}
                                    </h3>
                                </div>
                                <div class="category-rich-content text-sm md:text-base text-[#1f2937] dark:text-gray-300 leading-relaxed max-h-[420px] overflow-y-auto pr-1">
                                    {!! $seoTextHtml !!}
                                </div>
                            </div>
                        @endif
                    </aside>

                    <section>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <h2 class="text-2xl md:text-3xl font-semibold text-title dark:text-white">
                                {{ $category->name_translated }}
                            </h2>
                            <span class="text-sm md:text-base text-gray-500 dark:text-gray-300">
                                {{ $products->total() }} {{ __('ui.products') }}
                            </span>
                        </div>

                        @if($hasProducts)
                            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">
                                @foreach($products as $product)
                                    @php
                                        $detail = $product->detail ?? $product->firstDetail ?? $product->details->first();
                                        $image = $detail?->image_url
                                            ?? $product->main_image
                                            ?? asset('assets/img/shortcode/product-card/pdct-01.jpg');
                                        $image = \Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : asset($image);

                                        $price = (float) ($detail?->getPrice() ?? 0);
                                        $discountPrice = $detail?->getDiscountPrice();
                                        $symbol = $detail?->getCurrencySymbol() ?? '₺';

                                        $productUrl = route('product.show', [
                                            'locale' => $locale,
                                            'segment' => $segmentProduct,
                                            'product' => $product->slug_translated,
                                        ]);
                                    @endphp

                                    <a href="{{ $productUrl }}"
                                        class="group rounded-xl border border-[#17243026] border-opacity-15 bg-white dark:bg-dark-secondary p-4 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition duration-300">
                                        <div class="relative overflow-hidden rounded-lg">
                                            <img src="{{ $image }}" alt="{{ $product->name_translated }}"
                                                class="w-full h-[220px] object-cover rounded-lg group-hover:scale-105 transition duration-500">
                                        </div>

                                        <h4 class="mt-4 text-base md:text-lg font-semibold text-[#172430] dark:text-white line-clamp-2">
                                            {{ $product->name_translated }}
                                        </h4>

                                        <div class="mt-2 flex items-center gap-2 flex-wrap">
                                            @if($discountPrice)
                                                <span class="text-primary font-semibold">
                                                    {{ number_format((float) $discountPrice, 2, ',', '.') }} {{ $symbol }}
                                                </span>
                                                <span class="text-gray-400 line-through text-sm">
                                                    {{ number_format((float) $price, 2, ',', '.') }} {{ $symbol }}
                                                </span>
                                            @else
                                                <span class="text-primary font-semibold">
                                                    {{ number_format((float) $price, 2, ',', '.') }} {{ $symbol }}
                                                </span>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            </div>

                            <div class="mt-10 flex justify-center">
                                {{ $products->withQueryString()->links() }}
                            </div>
                        @else
                            <div
                                class="rounded-xl border border-[#17243026] border-opacity-15 bg-[#FAFAFA] dark:bg-dark-secondary p-8 md:p-12 text-center">
                                <p class="text-gray-500 dark:text-gray-300 text-lg">
                                    {{ __('ui.no_data_available') }}
                                </p>
                            </div>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
