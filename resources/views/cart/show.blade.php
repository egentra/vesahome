@extends('layouts.main')

@section('title', __('ui.cart'))

@section('content')

    <!-- Banner Start -->
    <div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
        style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
        <div class="text-center w-full">
            <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center text-2xl">
                {{ __('ui.cart') }}
            </h2>
            <ul
                class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white mt-3 md:mt-4 flex-wrap">
                <li><a href="{{ url('/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ __('ui.cart') }}</li>
            </ul>
        </div>
    </div>
    <!-- Banner End -->

    @if($cartItems->isEmpty())

        <div class="s-py-100">
            <div class="container max-w-[560px] mx-auto px-4">
                <div
                    class="rounded-2xl border border-[#17243026] border-opacity-15 bg-[#FAFAFA] dark:bg-dark-secondary px-8 py-12 md:py-16 text-center shadow-sm">
                    <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-white dark:bg-title border border-[#E3E5E6] dark:border-white/10">
                        <svg class="h-10 w-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl md:text-3xl font-semibold text-title dark:text-white mb-3">
                        {{ __('ui.empty_cart') }}
                    </h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-8 leading-relaxed">
                        {{ __('cart.sepet_bos') }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ url(app()->getLocale() . '/products') }}"
                            class="btn btn-theme-solid w-full sm:w-auto justify-center"
                            data-text="{{ __('auth.continue_shopping') }}">
                            <span>{{ __('auth.continue_shopping') }}</span>
                        </a>
                        <a href="{{ url('/') }}"
                            class="btn btn-outline w-full sm:w-auto justify-center"
                            data-text="{{ __('ui.home') }}">
                            <span>{{ __('ui.home') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    @else

        @php
            $currency = strtoupper(optional($cartItems->first())->currency ?? 'TRY');
            $currencySymbol = match ($currency) {
                'TRY' => '₺',
                'EUR' => '€',
                'USD' => '$',
                default => $currency . ' ',
            };
        @endphp

        <div class="s-py-100" data-aos="fade-up">
            <div class="container">
                <div class="max-w-[1220px] mx-auto">

                    {{-- Üst bilgi çubuğu --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-8 md:mb-10">
                        <div>
                            <h3 class="text-xl md:text-2xl font-semibold text-title dark:text-white leading-tight">
                                {{ __('ui.cart') }}
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                {{ $totalQuantity ?? 0 }} {{ __('ui.piece') }} · {{ __('auth.sub_total') }}:
                                <span class="text-title dark:text-white font-medium">
                                    {{ $currencySymbol }}{{ number_format($subtotal ?? 0, 2) }}
                                </span>
                            </p>
                        </div>
                        <a href="{{ url(app()->getLocale() . '/products') }}"
                            class="btn btn-sm btn-outline w-full sm:w-auto shrink-0"
                            data-text="{{ __('auth.continue_shopping') }}">
                            <span>{{ __('auth.continue_shopping') }}</span>
                        </a>
                    </div>

                    <div class="flex flex-col xl:flex-row gap-[30px] xl:gap-[50px]">

                        {{-- SOL: Sepet satırları --}}
                        <div class="flex-1 min-w-0 space-y-4">

                            {{--
                                Sepet satırları: tek kutu, masaüstünde thead + tbody aynı grid şablonu (kayma yok).
                                Mobil: kart içi sabit blok sırası (ürün → fiyat/satır → adet/sil).
                            --}}
                            <div
                                class="rounded-2xl border border-[#17243026]/15 bg-white dark:bg-dark-secondary overflow-hidden shadow-sm ring-1 ring-black/[0.04] dark:ring-white/[0.06]">

                                <div
                                    class="hidden md:grid md:grid-cols-[minmax(0,1fr)_92px_144px_104px_48px] md:gap-x-4 lg:gap-x-6 md:items-stretch md:px-5 lg:px-6 md:py-3.5 bg-[#FAFAFA] dark:bg-title/40 border-b border-[#17243026]/10 text-[11px] sm:text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                    <div class="min-w-0 self-center">{{ __('auth.product_information') }}</div>
                                    <div class="text-center self-center tabular-nums">{{ __('auth.price') }}</div>
                                    <div class="text-center self-center">{{ __('auth.quantity') }}</div>
                                    <div class="text-right self-center">{{ __('auth.total') }}</div>
                                    <div class="flex justify-center self-center" aria-hidden="true">
                                        <span class="sr-only">{{ __('auth.remove') }}</span>
                                    </div>
                                </div>

                                <ul class="divide-y divide-[#17243026]/10" role="list">
                                    @foreach($cartItems as $item)
                                        @php
                                            $src = $item->image ?? null;
                                            if (!is_string($src) || $src === '') {
                                                $src = asset('images/placeholder-product.png');
                                            } elseif (\Illuminate\Support\Str::startsWith($src, ['http://', 'https://'])) {
                                                //
                                            } else {
                                                $src = asset($src);
                                            }

                                            $productUrl = route('product.show', [
                                                app()->getLocale(),
                                                config('locales.route_segments.product')[app()->getLocale()],
                                                $item->product->slug[app()->getLocale()] ?? $item->product->slug[config('app.fallback_locale')],
                                            ]);
                                        @endphp

                                        <li class="cart-line-item group" role="listitem">

                                            {{-- Mobil --}}
                                            <div class="md:hidden p-4 sm:p-5">
                                                <div class="flex gap-3 sm:gap-4">
                                                    <a href="{{ $productUrl }}"
                                                        class="h-[72px] w-[72px] sm:h-20 sm:w-20 shrink-0 overflow-hidden rounded-xl border border-[#E3E5E6] bg-[#FAFAFA] dark:border-white/10 dark:bg-title">
                                                        <img src="{{ $src }}" class="h-full w-full object-cover" alt="{{ $item->product_name }}" loading="lazy">
                                                    </a>
                                                    <div class="min-w-0 flex-1">
                                                        <p class="truncate text-[11px] font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                                            {{ optional($item->product->category)->name_translated ?? optional($item->product->category)->name ?? '' }}
                                                        </p>
                                                        <h5 class="mt-0.5 text-base font-semibold leading-snug text-title dark:text-white">
                                                            <a href="{{ $productUrl }}" class="hover:text-primary transition-colors">
                                                                {{ $item->product_name }}
                                                            </a>
                                                        </h5>
                                                        @if($item->variant)
                                                            <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-300">{{ $item->variant }}</p>
                                                        @endif
                                                        @if($item->is_custom_size)
                                                            <p class="mt-1.5 text-sm font-medium text-primary">
                                                                {{ __('ui.custom_size') }}:
                                                                {{ $item->custom_width_cm }} × {{ $item->custom_length_cm }} cm
                                                                <span class="ml-1 font-normal text-gray-500">
                                                                    ({{ number_format($item->calculated_square_meter, 2) }} m²)
                                                                </span>
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="mt-4 grid grid-cols-2 gap-3 border-t border-[#17243026]/10 pt-4">
                                                    <div>
                                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('auth.price') }}</p>
                                                        <p class="mt-0.5 text-base font-semibold tabular-nums text-title dark:text-white">
                                                            {{ $currencySymbol }}{{ number_format($item->unit_price, 2) }}
                                                        </p>
                                                        @if($item->is_custom_size)
                                                            <p class="mt-0.5 text-[11px] text-gray-500">
                                                                {{ number_format($item->calculated_square_meter, 2) }} m² · {{ __('ui.unit_price') }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('auth.total') }}</p>
                                                        <p class="mt-0.5 text-lg font-bold tabular-nums text-title dark:text-white">
                                                            {{ $currencySymbol }}{{ number_format($item->total_price, 2) }}
                                                        </p>
                                                        @if($item->is_custom_size)
                                                            <p class="mt-0.5 text-[11px] text-gray-500">
                                                                {{ number_format($item->calculated_square_meter * $item->quantity, 2) }} m²
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                                    <div>
                                                        <p class="mb-1.5 text-xs text-gray-500 dark:text-gray-400">{{ __('auth.quantity') }}</p>
                                                        <div class="inc-dec inline-flex items-center gap-2 rounded-lg border border-[#E3E5E6] bg-[#FAFAFA] px-1 py-1 dark:border-white/10 dark:bg-title">
                                                            <button type="button"
                                                                class="dec flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-white text-gray-700 shadow-sm dark:bg-dark-secondary dark:text-gray-200 hover:bg-primary hover:text-white dark:hover:bg-primary"
                                                                data-id="{{ $item->id }}" aria-label="-1">
                                                                <svg width="14" height="2" viewBox="0 0 14 2"><rect width="14" height="2" fill="currentColor" /></svg>
                                                            </button>
                                                            <input
                                                                class="w-10 border-0 bg-transparent text-center text-sm font-semibold tabular-nums text-title dark:text-white focus:ring-0"
                                                                type="text" value="{{ $item->quantity }}" readonly inputmode="numeric" aria-label="{{ __('auth.quantity') }}">
                                                            <button type="button"
                                                                class="inc flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-white text-gray-700 shadow-sm dark:bg-dark-secondary dark:text-gray-200 hover:bg-primary hover:text-white dark:hover:bg-primary"
                                                                data-id="{{ $item->id }}" aria-label="+1">
                                                                <svg width="14" height="14" viewBox="0 0 14 14">
                                                                    <path d="M6 0H8V6H14V8H8V14H6V8H0V6H6V0Z" fill="currentColor" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <button type="button"
                                                        class="remove-cart-item inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#E3E5E6] bg-white text-gray-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 dark:border-white/10 dark:bg-title dark:hover:bg-red-500/15 dark:hover:text-red-400"
                                                        data-id="{{ $item->id }}"
                                                        title="{{ __('auth.remove') }}"
                                                        aria-label="{{ __('auth.remove') }}">
                                                        <svg class="h-4 w-4" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                                                            <path d="M1 1L11 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                                            <path d="M11 1L1 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>

                                            {{-- Masaüstü: thead ile birebir aynı grid --}}
                                            <div
                                                class="hidden md:grid md:grid-cols-[minmax(0,1fr)_92px_144px_104px_48px] md:gap-x-4 lg:gap-x-6 md:items-center md:px-5 lg:px-6 md:py-5 md:min-h-[96px]">
                                                <div class="flex min-w-0 gap-3 lg:gap-4">
                                                    <a href="{{ $productUrl }}"
                                                        class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-[#E3E5E6] bg-[#FAFAFA] dark:border-white/10 dark:bg-title lg:h-[88px] lg:w-[88px]">
                                                        <img src="{{ $src }}" class="h-full w-full object-cover" alt="{{ $item->product_name }}" loading="lazy">
                                                    </a>
                                                    <div class="min-w-0 flex-1 self-center py-0.5">
                                                        <p class="truncate text-[11px] font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                                            {{ optional($item->product->category)->name_translated ?? optional($item->product->category)->name ?? '' }}
                                                        </p>
                                                        <h5 class="mt-0.5 line-clamp-2 text-sm font-semibold leading-snug text-title dark:text-white lg:text-base">
                                                            <a href="{{ $productUrl }}" class="hover:text-primary transition-colors">
                                                                {{ $item->product_name }}
                                                            </a>
                                                        </h5>
                                                        @if($item->variant)
                                                            <p class="mt-1 line-clamp-2 text-xs text-gray-600 dark:text-gray-300">{{ $item->variant }}</p>
                                                        @endif
                                                        @if($item->is_custom_size)
                                                            <p class="mt-1 text-xs font-medium text-primary">
                                                                {{ $item->custom_width_cm }}×{{ $item->custom_length_cm }} cm
                                                                <span class="font-normal text-gray-500">({{ number_format($item->calculated_square_meter, 2) }} m²)</span>
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="text-center">
                                                    <p class="text-sm font-semibold tabular-nums text-title dark:text-white lg:text-base">
                                                        {{ $currencySymbol }}{{ number_format($item->unit_price, 2) }}
                                                    </p>
                                                    @if($item->is_custom_size)
                                                        <p class="mt-1 text-[10px] leading-tight text-gray-500 dark:text-gray-400">
                                                            {{ number_format($item->calculated_square_meter, 2) }} m²
                                                        </p>
                                                    @endif
                                                </div>

                                                <div class="flex justify-center">
                                                    <div class="inc-dec inline-flex items-center gap-1.5 rounded-lg border border-[#E3E5E6] bg-[#FAFAFA] px-1 py-1 dark:border-white/10 dark:bg-title">
                                                        <button type="button"
                                                            class="dec flex h-8 w-8 items-center justify-center rounded-md bg-white text-gray-700 dark:bg-dark-secondary dark:text-gray-200 hover:bg-primary hover:text-white dark:hover:bg-primary"
                                                            data-id="{{ $item->id }}" aria-label="-1">
                                                            <svg width="14" height="2" viewBox="0 0 14 2"><rect width="14" height="2" fill="currentColor" /></svg>
                                                        </button>
                                                        <input
                                                            class="w-9 border-0 bg-transparent text-center text-sm font-semibold tabular-nums text-title dark:text-white focus:ring-0"
                                                            type="text" value="{{ $item->quantity }}" readonly>
                                                        <button type="button"
                                                            class="inc flex h-8 w-8 items-center justify-center rounded-md bg-white text-gray-700 dark:bg-dark-secondary dark:text-gray-200 hover:bg-primary hover:text-white dark:hover:bg-primary"
                                                            data-id="{{ $item->id }}" aria-label="+1">
                                                            <svg width="14" height="14" viewBox="0 0 14 14">
                                                                <path d="M6 0H8V6H14V8H8V14H6V8H0V6H6V0Z" fill="currentColor" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="text-right">
                                                    <p class="text-sm font-bold tabular-nums text-title dark:text-white lg:text-base">
                                                        {{ $currencySymbol }}{{ number_format($item->total_price, 2) }}
                                                    </p>
                                                    @if($item->is_custom_size)
                                                        <p class="mt-1 text-[10px] text-gray-500 dark:text-gray-400">
                                                            {{ number_format($item->calculated_square_meter * $item->quantity, 2) }} m²
                                                        </p>
                                                    @endif
                                                </div>

                                                <div class="flex justify-center">
                                                    <button type="button"
                                                        class="remove-cart-item flex h-9 w-9 items-center justify-center rounded-lg border border-transparent text-gray-400 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10 dark:hover:text-red-400"
                                                        data-id="{{ $item->id }}"
                                                        title="{{ __('auth.remove') }}"
                                                        aria-label="{{ __('auth.remove') }}">
                                                        <svg class="h-4 w-4" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                                                            <path d="M1 1L11 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                                            <path d="M11 1L1 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        {{-- SAĞ: Özet --}}
                        <aside class="w-full xl:w-[400px] xl:max-w-[400px] shrink-0 xl:sticky xl:top-28 xl:self-start space-y-6">

                            {{-- Kupon --}}
                            <div class="rounded-xl border border-[#17243026] border-opacity-15 bg-[#FAFAFA] dark:bg-dark-secondary p-6 md:p-7">
                                <h4 class="text-lg font-semibold text-title dark:text-white mb-4">
                                    {{ __('auth.missing_coupon_code') }}
                                </h4>

                                @if(session('success'))
                                    <div class="mb-4 flex gap-3 rounded-xl border border-green-200 bg-green-50 dark:bg-green-500/10 px-4 py-3 text-sm text-green-800 dark:text-green-300">
                                        <span class="shrink-0">✔</span>
                                        <span>{{ session('success') }}</span>
                                    </div>
                                @endif

                                @if(session('error'))
                                    <div class="mb-4 flex gap-3 rounded-xl border border-red-200 bg-red-50 dark:bg-red-500/10 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                                        <span class="shrink-0">⚠</span>
                                        <span>{{ session('error') }}</span>
                                    </div>
                                @endif

                                @if(!session('coupon'))
                                    <div class="rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-title p-4 shadow-sm">
                                        <form method="POST" action="{{ route('cart.apply.coupon') }}">
                                            @csrf
                                            <div class="flex flex-col sm:flex-row gap-3">
                                                <input name="code"
                                                    class="h-12 md:h-14 bg-snow dark:bg-dark-secondary border border-gray-200 dark:border-white/10 p-4 flex-1 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition placeholder:text-gray-400"
                                                    type="text" placeholder="{{ __('auth.coupon_code') }}" required>
                                                <button type="submit" class="btn btn-theme-solid px-6 rounded-lg whitespace-nowrap w-full sm:w-auto shrink-0"
                                                    data-text="{{ __('auth.apply') }}">
                                                    <span>{{ __('auth.apply') }}</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @else
                                    <div class="rounded-xl border border-green-200 dark:border-green-500/20 bg-green-50 dark:bg-green-500/10 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div>
                                            <div class="flex items-center gap-2 text-green-700 dark:text-green-300 font-semibold text-sm mb-1">
                                                <span>✔</span>
                                                <span>{{ __('auth.coupon_applied') }}</span>
                                            </div>
                                            <div class="text-sm text-gray-700 dark:text-gray-300">
                                                <strong>{{ session('coupon.code') }}</strong>
                                                <span class="text-primary font-medium ml-2">-{{ number_format(session('coupon.discount'), 2, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <form method="POST" action="{{ route('cart.remove.coupon') }}" class="w-full sm:w-auto">
                                            @csrf
                                            <button type="submit"
                                                class="w-full sm:w-auto px-4 py-2 text-sm rounded-lg bg-white/80 dark:bg-dark-secondary border border-green-200 dark:border-green-500/30 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition">
                                                {{ __('auth.remove') }}
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            {{-- Sipariş özeti --}}
                            <div class="rounded-xl border border-[#17243026] border-opacity-15 bg-[#FAFAFA] dark:bg-dark-secondary p-6 md:p-7 space-y-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1">
                                    {{ __('ui.cart') }}
                                </p>
                                <div class="flex justify-between text-base text-title dark:text-white font-medium">
                                    <span class="text-gray-600 dark:text-gray-400 font-normal">{{ __('auth.sub_total') }}</span>
                                    <span class="tabular-nums">{{ $currencySymbol }}{{ number_format($subtotal ?? 0, 2) }}</span>
                                </div>

                                <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                    <span>{{ __('ui.total_products') }}</span>
                                    <span>{{ $totalQuantity ?? 0 }} {{ __('ui.piece') }}</span>
                                </div>

                                @if(($totalSquareM ?? 0) > 0)
                                    <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                        <span>{{ __('ui.total_area') }}</span>
                                        <span>{{ number_format($totalSquareM, 2) }} m²</span>
                                    </div>
                                @endif

                                @if(($discountTotal ?? 0) > 0)
                                    <div class="flex justify-between text-base font-medium text-green-700 dark:text-green-400">
                                        <span>{{ __('auth.discount') }}</span>
                                        <span class="tabular-nums">-{{ $currencySymbol }}{{ number_format($discountTotal, 2) }}</span>
                                    </div>
                                @endif

                                <div class="pt-4 mt-2 border-t border-[#17243026] border-opacity-15">
                                    <div class="flex justify-between items-baseline gap-4">
                                        <span class="text-lg font-semibold text-title dark:text-white">{{ __('auth.total') }}</span>
                                        <span class="text-2xl font-bold text-primary tabular-nums">
                                            {{ $currencySymbol }}{{ number_format($grandTotal ?? 0, 2) }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                        {{ __('auth.secure_payment') }}
                                    </p>
                                </div>
                            </div>

                            {{-- Aksiyonlar --}}
                            <div class="flex flex-col gap-3">
                                <a href="{{ url(app()->getLocale() . '/checkout') }}"
                                    class="btn btn-theme-solid w-full justify-center text-center py-3.5 !text-white hover:!text-[#bb976d] before:!z-[-1]"
                                    data-text="{{ __('ui.checkout') }}">
                                    <span>{{ __('ui.checkout') }}</span>
                                </a>
                                <a href="{{ url(app()->getLocale() . '/products') }}"
                                    class="btn btn-outline w-full justify-center"
                                    data-text="{{ __('auth.continue_shopping') }}">
                                    <span>{{ __('auth.continue_shopping') }}</span>
                                </a>
                            </div>
                        </aside>

                    </div>
                </div>
            </div>
        </div>

    @endif

@endsection
