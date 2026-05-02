@extends('layouts.main')

@section('title', 'Order Success')

@section('content')

    @php
        $currency = strtoupper($order->currency ?? 'TRY');
        $symbol = match ($currency) {
            'TRY' => '₺',
            'EUR' => '€',
            'USD' => '$',
            default => '$',
        };

        $formatMoney = fn($value) => $symbol . number_format((float) $value, 2, ',', '.');
    @endphp

    <div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
        style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
        <div class="text-center w-full">
            <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center text-2xl">
                {{ __('cart.siparis_basarili') }}
            </h2>
            <ul
                class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white mt-3 md:mt-4 flex-wrap">
                <li><a href="{{ url('/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ __('cart.siparis_tamamlandi') }}</li>
            </ul>
        </div>
    </div>

    <div class="s-py-100">
        <div class="container">
            <div class="max-w-[1220px] mx-auto grid lg:grid-cols-2 gap-[30px] lg:gap-[50px]">

                <div class="space-y-6">
                    <div
                        class="rounded-xl border border-[#17243026] border-opacity-15 bg-[#FAFAFA] dark:bg-dark-secondary p-[26px] md:p-[36px]">
                        <div class="w-16 h-16 rounded-full bg-green-100 dark:bg-green-500/20 text-green-600 flex items-center justify-center text-2xl font-bold">
                            ✓
                        </div>

                        <h3 class="mt-5 text-2xl md:text-3xl font-semibold text-title dark:text-white">
                            {{ __('cart.siparis_alindi') }}
                        </h3>

                        <p class="mt-3 text-base md:text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                            {{ __('cart.siparis_bilgilendirme') }}
                        </p>

                        <div class="mt-6 grid sm:grid-cols-2 gap-3">
                            <div class="rounded-lg bg-white dark:bg-title p-4 border border-[#17243026] border-opacity-10">
                                <p class="text-xs uppercase tracking-wide text-gray-500">Sipariş No</p>
                                <p class="mt-1 text-lg font-semibold text-title dark:text-white">{{ $order->order_number }}</p>
                            </div>
                            <div class="rounded-lg bg-white dark:bg-title p-4 border border-[#17243026] border-opacity-10">
                                <p class="text-xs uppercase tracking-wide text-gray-500">Sipariş Tarihi</p>
                                <p class="mt-1 text-lg font-semibold text-title dark:text-white">
                                    {{ optional($order->created_at)->format('d.m.Y H:i') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ url(app()->getLocale() . '/products') }}" class="btn btn-theme-solid"
                                data-text="{{ __('auth.continue_shopping') }}">
                                <span>{{ __('auth.continue_shopping') }}</span>
                            </a>

                            <a href="{{ url(app()->getLocale() . '/order-history') }}" class="btn btn-outline"
                                data-text="{{ __('cart.order_history') }}">
                                <span>{{ __('cart.order_history') }}</span>
                            </a>
                        </div>
                    </div>

                    <div
                        class="rounded-xl border border-[#17243026] border-opacity-15 bg-[#FAFAFA] dark:bg-dark-secondary p-[26px] md:p-[36px]">
                        <h4 class="text-xl md:text-2xl font-semibold text-title dark:text-white mb-5">
                            {{ __('cart.invoice_info') }}
                        </h4>

                        <div class="grid gap-3 text-sm md:text-base text-title dark:text-white">
                            <div class="flex justify-between gap-3"><span class="text-gray-500">Ad Soyad</span>
                                <span class="font-medium text-right">{{ $order->billing_name }}</span>
                            </div>
                            <div class="flex justify-between gap-3"><span class="text-gray-500">E-posta</span>
                                <span class="font-medium text-right">{{ $order->billing_email }}</span>
                            </div>
                            <div class="flex justify-between gap-3"><span class="text-gray-500">Telefon</span>
                                <span class="font-medium text-right">{{ $order->billing_phone }}</span>
                            </div>
                            <div class="flex justify-between gap-3"><span class="text-gray-500">Konum</span>
                                <span class="font-medium text-right">{{ $order->billing_city }}, {{ $order->billing_country }}</span>
                            </div>
                            <div class="flex justify-between gap-3"><span class="text-gray-500">Adres</span>
                                <span class="font-medium text-right">{{ $order->billing_address }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-xl border border-[#17243026] border-opacity-15 bg-[#FAFAFA] dark:bg-dark-secondary p-[26px] md:p-[36px] h-fit">
                    <h4 class="text-xl md:text-2xl font-semibold text-title dark:text-white mb-6">
                        {{ __('cart.order_summary') }}
                    </h4>

                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            @php
                                $img = $item->product_image ?: 'assets/img/gallery/cart/cart-01.jpg';
                                $img = \Illuminate\Support\Str::startsWith($img, ['http://', 'https://']) ? $img : asset($img);

                                $productName = $item->name_translated ?: 'Ürün';
                                $quantity = max((int) ($item->quantity ?? 1), 1);
                                $unitPrice = (float) $item->getUnitPrice();
                                $lineTotal = (float) $item->getTotalPrice();
                                $lineSquareMeter = (float) $item->getLineSquareMeter();
                                $isCustom = (bool) ($item->is_custom_size ?? false);
                            @endphp

                            <div class="rounded-lg border border-[#17243026] border-opacity-10 bg-white dark:bg-title p-3.5 md:p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img src="{{ $img }}" alt="{{ $productName }}"
                                            class="w-14 h-14 rounded-lg object-cover border border-[#E3E5E6] dark:border-white/10">
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-title dark:text-white truncate">{{ $productName }}</p>
                                            <p class="text-xs text-gray-500 mt-0.5">x{{ $quantity }}</p>
                                            @if($lineSquareMeter > 0)
                                                <p class="text-xs text-gray-500 mt-0.5">
                                                    {{ number_format($lineSquareMeter, 2, ',', '.') }} m²
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right whitespace-nowrap">
                                        <p class="text-[11px] uppercase tracking-wide text-gray-500">{{ __('cart.m2_fiyat') }}</p>
                                        <p class="text-sm md:text-base font-semibold text-title dark:text-white">
                                            {{ $symbol }}{{ number_format($lineTotal, 2, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                @if($isCustom && $lineSquareMeter > 0)
                                    <div class="mt-2 flex items-center justify-between text-xs sm:text-sm">
                                        <span class="text-gray-500">{{ __('ui.unit_price') }} / m²</span>
                                        <span class="font-medium text-title dark:text-white">
                                            {{ $symbol }}{{ number_format($unitPrice, 2, ',', '.') }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-7 pt-6 border-t border-bdr-clr dark:border-bdr-clr-drk space-y-3">
                        <div class="flex justify-between text-base text-title dark:text-white">
                            <span>{{ __('auth.sub_total') }}</span>
                            <span>{{ $formatMoney($order->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-base text-title dark:text-white">
                            <span>{{ __('auth.coupon_discount') }}</span>
                            <span>-{{ $formatMoney($order->discount_total) }}</span>
                        </div>
                        <div class="flex justify-between text-base text-title dark:text-white">
                            <span>{{ __('auth.fast_shipping') }}</span>
                            <span>{{ $formatMoney($order->shipping_total) }}</span>
                        </div>
                        <div class="flex justify-between text-xl font-bold text-title dark:text-white pt-2 border-t border-bdr-clr dark:border-bdr-clr-drk">
                            <span>{{ __('auth.total') }}</span>
                            <span class="text-primary">{{ $formatMoney($order->grand_total) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
