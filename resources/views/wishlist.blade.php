@extends('layouts.main')

@section('title', __('ui.wishlist'))

@section('content')
    <div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
        style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
        <div class="text-center w-full">
            <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center">{{ __('ui.wishlist') }}</h2>
            <ul
                class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white mt-3 md:mt-4">
                <li><a href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ __('ui.wishlist') }}</li>
            </ul>
        </div>
    </div>

    <div class="s-py-100" data-aos="fade-up">
        <div class="container-fluid">
            <div class="max-w-[1720px] mx-auto flex items-start gap-8 md:gap-12 2xl:gap-24 flex-col md:flex-row">
                <aside class="w-full md:w-[220px] lg:w-[300px] flex-none">
                    <ul
                        class="divide-y dark:divide-paragraph text-title dark:text-white text-base sm:text-lg lg:text-xl flex flex-col justify-center leading-none">
                        <li class="pb-3 lg:pb-6 pl-6 lg:pl-12">
                            <a class="duration-300 hover:text-primary"
                                href="{{ url(app()->getLocale() . '/my-account') }}">{{ __('auth.my_account') }}</a>
                        </li>
                        <li class="py-3 lg:py-6 pl-6 lg:pl-12">
                            <a class="duration-300 hover:text-primary"
                                href="{{ url(app()->getLocale() . '/edit-account') }}">{{ __('auth.edit_account') }}</a>
                        </li>
                        <li class="py-3 lg:py-6 pl-6 lg:pl-12">
                            <a class="duration-300 hover:text-primary"
                                href="{{ url(app()->getLocale() . '/order-history') }}">{{ __('auth.order_history') }}</a>
                        </li>
                        <li class="active text-primary py-3 lg:py-6 pl-6 lg:pl-12">
                            <a class="duration-300 hover:text-primary"
                                href="{{ route('wishlist.page', ['locale' => app()->getLocale()]) }}">{{ __('ui.wishlist') }}</a>
                        </li>
                        <li class="pt-3 lg:pt-6 pl-6 lg:pl-12">
                            <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}">
                                @csrf
                                <button type="submit" class="duration-300 hover:text-primary text-left">
                                    {{ __('auth.logout') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </aside>

                <main class="w-full md:w-auto md:flex-1">
                    <div class="flex items-center justify-between gap-3 mb-6">
                        <h3 class="text-title dark:text-white text-2xl font-semibold">
                            {{ __('ui.wishlist') }}
                        </h3>
                        <span class="text-sm text-paragraph dark:text-gray-300">
                            {{ ($wishlistItems ?? collect())->count() }} urun
                        </span>
                    </div>

                    @if(session('success'))
                        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 text-green-700 px-4 py-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 text-red-700 px-4 py-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @forelse(($wishlistItems ?? collect()) as $item)
                            @php
                                $locale = app()->getLocale();
                                $product = $item->product;
                                $detail = $item->productDetail;

                                $segment = config('locales.route_segments.product.' . $locale)
                                    ?? config('locales.route_segments.product')[$locale]
                                    ?? 'product';

                                $productSlug = $product->slug[$locale]
                                    ?? $product->slug[config('app.fallback_locale')]
                                    ?? null;

                                $productUrl = $productSlug
                                    ? route('product.show', ['locale' => $locale, 'segment' => $segment, 'product' => $productSlug])
                                    : '#';

                                $image = $detail?->image_url ?? asset('assets/img/no-image.png');
                                $productName = $product->name_translated ?? $product->name ?? 'Product';
                                $categoryName = $product->category?->name_translated ?? 'Product';

                                $currencySymbol = $detail?->getCurrencySymbol() ?? '₺';
                                $basePrice = (float) ($detail?->discount_price ?? $detail?->price ?? 0);
                            @endphp

                            <article
                                class="bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-white/10 rounded-xl overflow-hidden group">
                                <a href="{{ $productUrl }}" class="block overflow-hidden">
                                    <img src="{{ $image }}" alt="{{ $productName }}"
                                        class="w-full h-60 object-cover transition-transform duration-300 group-hover:scale-105">
                                </a>

                                <div class="p-5">
                                    <div class="flex items-center justify-between gap-3 mb-3">
                                        <span class="text-sm text-paragraph dark:text-gray-300 truncate">{{ $categoryName }}</span>
                                        <span class="text-base font-semibold text-primary whitespace-nowrap">
                                            {{ number_format($basePrice, 2) }} {{ $currencySymbol }}
                                        </span>
                                    </div>

                                    <h4 class="text-lg font-semibold text-title dark:text-white leading-snug min-h-[56px]">
                                        <a href="{{ $productUrl }}" class="hover:text-primary transition-colors">
                                            {{ $productName }}
                                        </a>
                                    </h4>

                                    <div class="mt-5 flex items-center gap-3">
                                        <a href="{{ $productUrl }}" class="btn btn-outline btn-sm flex-1 text-center"
                                            data-text="{{ __('auth.quick_view') }}">
                                            <span>{{ __('auth.quick_view') }}</span>
                                        </a>

                                        <form method="POST"
                                            action="{{ route('wishlist.remove', ['locale' => app()->getLocale(), 'id' => $item->id]) }}"
                                            class="shrink-0">
                                            @csrf
                                            <button type="submit"
                                                class="w-10 h-10 rounded-full border border-[#E3E5E6] dark:border-white/10 flex items-center justify-center text-title dark:text-white hover:bg-primary hover:text-white hover:border-primary transition"
                                                aria-label="{{ __('auth.remove_from_wishlist') }}">
                                                <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path class="fill-current"
                                                        d="M0.636719 1.56306L1.56306 0.636719L4.98839 4.06204L8.41371 0.636719L9.31851 1.54152L5.89319 4.96685L9.3616 8.43526L8.43526 9.3616L4.96685 5.89319L1.54152 9.31851L0.636719 8.41371L4.06204 4.98839L0.636719 1.56306Z" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div
                                class="col-span-full bg-white dark:bg-dark-secondary border border-dashed border-[#D9DDE0] dark:border-white/15 rounded-xl p-10 text-center">
                                <h4 class="text-xl font-semibold text-title dark:text-white">{{ __('ui.wishlist') }}</h4>
                                <p class="text-paragraph dark:text-gray-300 mt-2">Favori listenizde henuz urun bulunmuyor.</p>
                                <a href="{{ url(app()->getLocale() . '/') }}" class="btn btn-solid btn-sm mt-5"
                                    data-text="{{ __('auth.continue_shopping') }}">
                                    <span>{{ __('auth.continue_shopping') }}</span>
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>    
        </div>
    </div>
@endsection
