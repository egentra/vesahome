<!-- resources/views/checkout.blade.php -->
@extends('layouts.main')

@section('title', 'Checkout Page')

@section('content')

    <!-- Banner Start -->
    <div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
        style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
        <div class="text-center w-full">
            <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center text-2xl">
                {{ __('ui.checkout') }}
            </h2>
            <ul
                class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white mt-3 md:mt-4 flex-wrap">
                <li><a href="{{ url('/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ __('ui.checkout') }}</li>
            </ul>
        </div>
    </div>
    <!-- Banner End -->

    <!-- Checkout Area Start -->
    <div class="s-py-100">
        <div class="container">

            <div class="max-w-[1220px] mx-auto grid lg:grid-cols-2 gap-[30px] lg:gap-[70px]">

                <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}" class="contents" novalidate>
                    @csrf

                    <div class="bg-[#FAFAFA] dark:bg-dark-secondary p-[30px] md:p-[40px] lg:p-[50px] border border-[#17243026] border-opacity-15 rounded-xl"
                        data-aos="fade-up">

                        @php
                            $success = session()->pull('success');
                            $error = session()->pull('error');
                            $checkoutErrors = collect($errors->all());

                            if (!empty($error)) {
                                $checkoutErrors->prepend($error);
                            }

                            $checkoutErrors = $checkoutErrors
                                ->filter(fn($msg) => is_string($msg) && trim($msg) !== '')
                                ->unique()
                                ->values();
                        @endphp

                        <div class="mb-[30px] space-y-4" data-checkout-coupon-section>

                            {{-- HEADER --}}
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <h4 class="text-lg md:text-xl font-semibold text-title dark:text-white">
                                    {{ __('auth.missing_coupon_code') }}
                                </h4>

                                @if(!session('coupon'))
                                    <button type="button"
                                        class="add-coupon-code text-sm text-primary underline hover:opacity-80 transition">
                                        {{ __('auth.click_here_to_add') }}
                                    </button>
                                @endif
                            </div>

                            {{-- ALERT --}}
                            @if($success)
                                <div
                                    class="flex items-start gap-3 p-4 rounded-xl border border-green-200 bg-green-50 dark:bg-green-500/10">
                                    <div class="text-green-600 text-lg mt-[2px]">✔</div>
                                    <div class="text-sm text-green-700 dark:text-green-300 font-medium">
                                        {{ $success }}
                                    </div>
                                </div>
                            @endif

                            @if($error)
                                <div
                                    class="flex items-start gap-3 p-4 rounded-xl border border-red-200 bg-red-50 dark:bg-red-500/10">
                                    <div class="text-red-500 text-lg mt-[2px]">⚠</div>
                                    <div class="text-sm text-red-600 dark:text-red-300 font-medium">
                                        {{ $error }}
                                    </div>
                                </div>
                            @endif

                            {{-- COUPON INPUT (inputs submit via form="checkout-coupon-apply-form" — no nested form) --}}
                            @if(!session('coupon'))

                                <div class="coupon-wrapper hidden">

                                    <div
                                        class="p-5 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-title shadow-sm">

                                        <div class="flex flex-col sm:flex-row gap-3">

                                            <input name="code" form="checkout-coupon-apply-form" class="h-12 md:h-14 bg-snow dark:bg-dark-secondary border border-gray-200 dark:border-white/10
                                            p-4 flex-1 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                                type="text" placeholder="{{ __('auth.coupon_code') }}" required>

                                            <button type="submit" form="checkout-coupon-apply-form"
                                                class="btn btn-theme-solid px-6 rounded-lg whitespace-nowrap w-full sm:w-auto"
                                                data-text="{{ __('auth.apply_coupon') }}">
                                                <span>{{ __('auth.apply_coupon') }}</span>
                                            </button>

                                        </div>

                                    </div>

                                </div>

                            @else

                                {{-- APPLIED --}}
                                <div
                                    class="p-5 rounded-xl border border-green-200 dark:border-green-500/20
                                    bg-green-50 dark:bg-green-500/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                                    <div class="flex items-center gap-3">

                                        <div class="text-green-600 text-lg">✔</div>

                                        <div>
                                            <div class="text-green-700 dark:text-green-300 font-semibold text-sm">
                                                {{ __('auth.coupon_applied') }}
                                            </div>

                                            <div class="text-sm text-gray-700 dark:text-gray-300">
                                                <strong>{{ session('coupon.code') }}</strong>
                                                <span class="ml-2 text-primary font-medium">
                                                    -{{ number_format(session('coupon.discount'), 2, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>

                                    </div>

                                    <button type="submit" form="checkout-coupon-remove-form" class="w-full sm:w-auto px-4 py-2 text-sm rounded-lg bg-red-50 dark:bg-red-500/10
                                            text-red-500 hover:bg-red-100 dark:hover:bg-red-500/20 transition">
                                        {{ __('auth.remove') }}
                                    </button>

                                </div>

                            @endif

                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                document.querySelectorAll('.add-coupon-code').forEach(btn => {
                                    btn.addEventListener('click', function () {
                                        const wrapper = this.closest('[data-checkout-coupon-section]')
                                            ?.querySelector('.coupon-wrapper');
                                        if (!wrapper) return;
                                        wrapper.classList.toggle('hidden');
                                        wrapper.classList.toggle('flex');
                                    });
                                });
                            });
                        </script>

                        <h4 class="font-semibold leading-none text-xl md:text-2xl mb-6 md:mb-[30px]">
                            {{ __('auth.billing_information') }}
                        </h4>

                        <div class="grid gap-5 md:gap-6">

                            <!-- FULL NAME -->
                            <div>
                                <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                    {{ __('auth.full_name') }}
                                </label>
                                <input name="billing_name" data-label="{{ __('auth.full_name') }}"
                                    class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                    type="text" required placeholder="{{ __('auth.enter_your_full_name') }}">
                            </div>

                            <!-- EMAIL -->
                            <div>
                                <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                    {{ __('auth.email') }}
                                </label>
                                <input name="billing_email" data-label="{{ __('auth.email') }}"
                                    class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                    type="email" required placeholder="{{ __('auth.email_placeholder') }}">
                            </div>

                            <!-- PHONE -->
                            <div>
                                <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                    {{ __('auth.phone_number') }}
                                </label>
                                <input name="billing_phone" data-label="{{ __('auth.phone_number') }}"
                                    class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                    type="text" required placeholder="{{ __('auth.phone_number_placeholder') }}">
                            </div>

                            <!-- COUNTRY -->
                            <div>
                                <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                    Country
                                </label>
                                <input name="billing_country" data-label="Country"
                                    class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                    type="text" required value="Turkey">
                            </div>

                            <!-- CITY + ZIP -->
                            <div class="grid md:grid-cols-2 gap-5 md:gap-6">
                                <div>
                                    <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                        {{ __('auth.city') }}
                                    </label>
                                    <input name="billing_city" data-label="{{ __('auth.city') }}"
                                        class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                        type="text" required placeholder="{{ __('auth.city') }}">
                                </div>

                                <div>
                                    <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                        {{ __('auth.zip_code') }}
                                    </label>
                                    <input name="billing_zip" data-label="{{ __('auth.zip_code') }}"
                                        class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                        type="text" required placeholder="1217">
                                </div>
                            </div>

                            <!-- ADDRESS -->
                            <div>
                                <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                    {{ __('auth.address_line_1') }}
                                </label>
                                <input name="billing_address" data-label="{{ __('auth.address_line_1') }}"
                                    class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                    type="text" required placeholder="{{ __('auth.address_line_1') }}">
                            </div>

                            <!-- ADDRESS 2 (opsiyonel) -->
                            <div>
                                <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                    {{ __('auth.address_line_2') }}
                                </label>
                                <input name="billing_address_2"
                                    class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                    type="text" placeholder="{{ __('auth.address_line_2') }}">
                            </div>

                            <!-- NOTES -->
                            <div>
                                <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                    {{ __('auth.additional_text') }}
                                </label>
                                <textarea name="notes"
                                    class="w-full h-[120px] bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                    placeholder="{{ __('auth.additional_text') }}"></textarea>
                            </div>

                        </div>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="200">
                        <div
                            class="bg-[#FAFAFA] dark:bg-dark-secondary pt-[30px] md:pt-[40px] lg:pt-[50px] px-[30px] md:px-[40px] lg:px-[50px] pb-[30px] border border-[#17243026] border-opacity-15 rounded-xl">
                            <h4 class="font-semibold leading-none text-xl md:text-2xl mb-6 md:mb-10">
                                {{ __('auth.product_information') }}
                            </h4>
                            <div class="grid gap-5 md:gap-6">

                                @foreach($cartItems as $item)

                                    @php
                                        $product = $item->product;
                                        $detail = $item->productDetail;

                                        $image = $detail?->image_url ?? asset('assets/img/gallery/cart/cart-01.jpg');

                                        $category = $detail?->category?->name_translated ?? '';
                                        $name = $product?->name_translated ?? '-';
                                        $productSlug = \Illuminate\Support\Str::slug((string) $name);
                                        $productUrl = ($product && $productSlug !== '')
                                            ? route('product.show', [
                                                'locale' => app()->getLocale(),
                                                'segment' => config('locales.route_segments.product.' . app()->getLocale()),
                                                'product' => $productSlug,
                                            ])
                                            : '#';

                                        $price = number_format($item->total_price, 2);
                                        $currencySymbol = match ($item->currency) {
                                            'TRY' => '₺',
                                            'EUR' => '€',
                                            'USD' => '$',
                                            default => '$'
                                        };
                                    @endphp

                                    <div class="flex items-center justify-between gap-5">
                                        <div class="flex items-center gap-3 md:gap-4 lg:gap-6 cart-product flex-wrap">

                                            <div class="w-16 sm:w-[70px] flex-none">
                                                <a href="{{ $productUrl }}" aria-label="{{ $name }}">
                                                    <img src="{{ $image }}" alt="{{ $name }}">
                                                </a>
                                            </div>

                                            <div class="flex-1">
                                                <h6 class="leading-none font-medium text-lg">
                                                    {{ $category }}
                                                </h6>

                                                <h5 class="font-semibold leading-none mt-2 text-xl">
                                                    <a href="{{ $productUrl }}" class="hover:text-primary transition-colors">
                                                        {{ $name }}
                                                    </a>
                                                </h5>
                                            </div>

                                        </div>

                                        <h6 class="leading-none text-lg font-bold">
                                            {{ $currencySymbol }}{{ $price }}
                                        </h6>
                                    </div>

                                @endforeach

                            </div>

                            <div
                                class="mt-6 pt-6 border-t border-bdr-clr dark:border-bdr-clr-drk text-right flex justify-end flex-col w-full ml-auto mr-0">

                                @php
                                    $currency = strtoupper(optional($cartItems->first())->currency ?? 'TRY');

                                    $symbol = match ($currency) {
                                        'TRY' => '₺',
                                        'EUR' => '€',
                                        'USD' => '$',
                                        default => '₺'
                                    };

                                    $discount = $discountTotal ?? 0;

                                    $grandTotal = max($subtotal - $discount, 0);
                                @endphp

                                <!-- SUBTOTAL -->
                                <div
                                    class="flex justify-between flex-wrap text-base sm:text-lg text-title dark:text-white font-medium">
                                    <span>{{ __('auth.sub_total') }}:</span>
                                    <span>{{ $symbol }}{{ number_format($subtotal, 2) }}</span>
                                </div>

                                <!-- COUPON -->
                                <div
                                    class="flex justify-between flex-wrap text-base sm:text-lg text-title dark:text-white font-medium mt-3">
                                    <span>{{ __('auth.coupon_discount') }}:</span>
                                    <span>-{{ $symbol }}{{ number_format($discount, 2) }}</span>
                                </div>

                                <!-- TOTAL -->
                                <div
                                    class="flex justify-between flex-wrap text-lg sm:text-xl font-bold text-title dark:text-white mt-4">
                                    <span>{{ __('auth.total') }}:</span>
                                    <span>{{ $symbol }}{{ number_format($grandTotal, 2) }}</span>
                                </div>

                            </div>
                            <div class="mt-6 pt-6 border-t border-bdr-clr dark:border-bdr-clr-drk">

                                @php
                                    $locale = app()->getLocale();

                                    $fastShippingPrice = match ($currency) {
                                        'TRY' => 39,
                                        'EUR' => 39,
                                        'USD' => 39,
                                        default => 39
                                    };
                                @endphp

                                <!-- FREE SHIPPING -->
                                <div
                                    class="flex justify-between flex-wrap text-base sm:text-lg text-title dark:text-white font-medium mt-3">
                                    <div>
                                        <label class="flex items-center gap-[10px] categoryies-iteem">
                                            <input class="appearance-none hidden" type="radio" name="shipping_type"
                                                value="free" {{ $locale === 'tr' ? 'checked' : '' }}>
                                            <span
                                                class="w-4 h-4 rounded-full border border-title dark:border-white flex items-center justify-center duration-300">
                                                <svg class="duration-300 opacity-0" width="8" height="8"
                                                    viewBox="0 0 10 10">
                                                    <rect width="10" height="10" rx="5" fill="#BB976D" />
                                                </svg>
                                            </span>
                                            <span
                                                class="sm:text-lg text-title dark:text-white block transform translate-y-[3px] select-none">
                                                {{ __('auth.free_shipping') }}:
                                            </span>
                                        </label>
                                    </div>
                                    <span>{{ $symbol }}0</span>
                                </div>

                                @if($locale !== 'tr')
                                    <!-- FAST SHIPPING -->
                                    <div
                                        class="flex justify-between flex-wrap text-base sm:text-lg text-title dark:text-white font-medium mt-3">
                                        <div>
                                            <label class="flex items-center gap-[10px] categoryies-iteem">
                                                <input class="appearance-none hidden" type="radio" name="shipping_type"
                                                    value="fast" checked>
                                                <span
                                                    class="w-4 h-4 rounded-full border border-title dark:border-white flex items-center justify-center duration-300">
                                                    <svg class="duration-300 opacity-0" width="8" height="8"
                                                        viewBox="0 0 10 10">
                                                        <rect width="10" height="10" rx="5" fill="#BB976D" />
                                                    </svg>
                                                </span>
                                                <span
                                                    class="sm:text-lg text-title dark:text-white block transform translate-y-[3px] select-none">
                                                    {{ __('auth.fast_shipping') }}:
                                                </span>
                                            </label>
                                        </div>
                                        <span>{{ $symbol }}{{ $fastShippingPrice }}</span>
                                    </div>
                                @endif

                            </div>
                            <div class="mt-6 pt-6 border-t border-bdr-clr dark:border-bdr-clr-drk">

                                @php
                                    $baseTotal = max($subtotal - $discount, 0);
                                @endphp

                                <div class="flex justify-between flex-wrap font-semibold leading-none text-2xl md:text-3xl">
                                    <span>{{ __('auth.total') }}:</span>

                                    <span id="checkout-total" data-base="{{ number_format($baseTotal, 2, '.', '') }}"
                                        data-currency="{{ $currency }}"
                                        data-fast-shipping="{{ number_format($fastShippingPrice, 2, '.', '') }}">
                                        {{ $symbol }}{{ number_format($baseTotal, 2) }}
                                    </span>
                                </div>

                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const totalEl = document.getElementById('checkout-total');
                                const radios = document.querySelectorAll('input[name="shipping_type"]');

                                if (!totalEl || radios.length === 0) return;

                                const baseTotal = parseFloat(totalEl.dataset.base);
                                const currency = totalEl.dataset.currency;
                                const fastShipping = parseFloat(totalEl.dataset.fastShipping || '0');

                                const symbol = {
                                    TRY: '₺',
                                    EUR: '€',
                                    USD: '$'
                                }[currency] || '₺';

                                function updateTotal() {
                                    const selected = document.querySelector('input[name="shipping_type"]:checked');
                                    let shipping = 0;

                                    if (selected && selected.value === 'fast') {
                                        shipping = fastShipping;
                                    }

                                    const newTotal = baseTotal + shipping;

                                    totalEl.innerText = symbol + newTotal.toFixed(2);
                                }

                                radios.forEach(radio => {
                                    radio.addEventListener('change', updateTotal);
                                });

                                updateTotal();
                            });
                        </script>
                        <div class="mt-7 md:mt-12">

                            <h4 class="font-semibold leading-none text-xl md:text-2xl mb-6 md:mb-10">
                                {{ __('auth.payment_method') }}
                            </h4>

                            <div class="flex gap-5 sm:gap-8 md:gap-12 flex-wrap">

                                <div>
                                    <label class="flex items-center gap-[10px] categoryies-iteem">

                                        <input class="appearance-none hidden" type="radio" name="payment_method"
                                            value="credit_card" checked>

                                        <span
                                            class="w-4 h-4 rounded-full border border-title dark:border-white flex items-center justify-center duration-300">
                                            <svg class="duration-300 opacity-0" width="8" height="8" viewBox="0 0 10 10"
                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="10" height="10" rx="5" fill="#BB976D" />
                                            </svg>
                                        </span>

                                        <span
                                            class="sm:text-lg text-title dark:text-white block sm:leading-none transform translate-y-[3px] select-none">
                                            {{ __('auth.debit_credit_card') }}
                                        </span>

                                    </label>

                                    <p class="ml-6 text-[15px] leading-none mt-2">
                                        {{ __('auth.secure_payment') }}
                                    </p>
                                </div>

                            </div>

                            <!-- TERMS -->
                            <div class="mt-6 sm:mt-8 md:mt-10">
                                <label class="flex items-center gap-2 iam-agree">

                                    <input class="appearance-none hidden" type="checkbox" name="terms"
                                        data-label="{{ __('auth.i_agree_terms') }}" required>

                                    <span
                                        class="w-6 h-6 rounded-[5px] border-2 border-title dark:border-white flex items-center justify-center duration-300">
                                        <svg class="duration-300 opacity-0 text-title dark:text-white fill-current"
                                            width="15" height="12" viewBox="0 0 20 15" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M18.3819 0.742676L6.10461 11.8998L2.25731 8.06381L0.763672 9.55745L6.20645 15.0002L20 2.32686L18.3819 0.742676Z" />
                                        </svg>
                                    </span>

                                    <span
                                        class="text-base sm:text-lg text-title dark:text-white leading-none select-none inline-block transform translate-y-[3px]">

                                        {{ __('auth.i_agree_terms') }}

                                        <a href="javascript:void(0)" id="open-terms-modal"
                                            class="underline text-primary ml-1">
                                            {{ __('auth.terms_conditions') }}
                                        </a>

                                    </span>

                                </label>
                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const openBtn = document.getElementById('open-terms-modal');
                                    const closeBtn = document.getElementById('close-terms-modal');
                                    const modal = document.getElementById('terms-modal');

                                    if (!openBtn || !modal) return;

                                    openBtn.addEventListener('click', function () {
                                        modal.classList.remove('hidden');
                                        modal.classList.add('flex');
                                    });

                                    if (closeBtn) {
                                        closeBtn.addEventListener('click', function () {
                                            modal.classList.add('hidden');
                                            modal.classList.remove('flex');
                                        });
                                    }

                                    modal.addEventListener('click', function (e) {
                                        if (e.target === modal) {
                                            modal.classList.add('hidden');
                                            modal.classList.remove('flex');
                                        }
                                    });
                                });
                            </script>

                            <!-- BUTTONS -->
                            <div class="mt-4 md:mt-6 flex flex-wrap gap-3 justify-end">
                                <button type="submit" class="btn btn-theme-solid"
                                    data-text="{{ __('auth.place_to_order') }}">
                                    <span>{{ __('auth.place_to_order') }}</span>
                                </button>

                            </div>

                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <form id="checkout-coupon-apply-form" method="POST" action="{{ route('cart.apply.coupon') }}" class="hidden"
        tabindex="-1" aria-hidden="true">@csrf</form>
    <form id="checkout-coupon-remove-form" method="POST" action="{{ route('cart.remove.coupon') }}" class="hidden"
        tabindex="-1" aria-hidden="true">@csrf</form>

    <div id="checkout-error-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/55 p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white dark:bg-dark-secondary shadow-2xl border border-[#17243026] border-opacity-15">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-bdr-clr dark:border-bdr-clr-drk">
                <h4 class="text-lg md:text-xl font-semibold text-title dark:text-white">
                    Form Hataları
                </h4>
                <button id="checkout-error-close" type="button"
                    class="w-9 h-9 rounded-lg bg-[#F3F3F3] dark:bg-title text-title dark:text-white hover:opacity-80 transition"
                    aria-label="Close">✕</button>
            </div>
            <div class="px-5 py-4">
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">
                    Lütfen aşağıdaki alanları kontrol edin:
                </p>
                <ul id="checkout-error-list" class="space-y-2 text-sm text-red-600 dark:text-red-300"></ul>
            </div>
            <div class="px-5 pb-5">
                <button id="checkout-error-ok" type="button" class="btn btn-theme-solid w-full"
                    data-text="{{ __('auth.place_to_order') }}">
                    <span>Tamam</span>
                </button>
            </div>
        </div>
    </div>

    @php
        $paytrOpen = (bool) session('paytr_open');
        $paytrIframeUrl = (string) (session('paytr_iframe_url') ?? '');
        $paytrOrderNumber = (string) (session('paytr_order_number') ?? '');
    @endphp

    <div id="paytr-modal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/65 p-3 md:p-6">
        <div class="w-full max-w-[980px] bg-white dark:bg-dark-secondary rounded-xl border border-[#17243026] border-opacity-15 shadow-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-bdr-clr dark:border-bdr-clr-drk flex items-center justify-between gap-3">
                <div>
                    <h4 class="text-lg md:text-xl font-semibold text-title dark:text-white">
                        Guvenli Odeme
                    </h4>
                    @if($paytrOrderNumber !== '')
                        <p class="text-xs md:text-sm text-paragraph dark:text-gray-300 mt-1">
                            {{ $paytrOrderNumber }}
                        </p>
                    @endif
                </div>
                <button id="paytr-modal-close" type="button"
                    class="w-9 h-9 rounded-lg bg-[#F3F3F3] dark:bg-title text-title dark:text-white hover:opacity-80 transition"
                    aria-label="Close">✕</button>
            </div>
            <div class="p-2 md:p-4 bg-[#FAFAFA] dark:bg-title">
                @if($paytrIframeUrl !== '')
                    <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>
                    <iframe src="{{ $paytrIframeUrl }}" id="paytriframe-modal" frameborder="0" scrolling="no"
                        style="width:100%;min-height:640px;background:#fff;border-radius:8px;"></iframe>
                    <script>iFrameResize({}, '#paytriframe-modal');</script>
                @else
                    <div class="p-6 text-center text-red-600 dark:text-red-300">
                        Odeme formu acilamadi. Lutfen tekrar deneyin.
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('frontend.checkout._kosullar')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('checkout-form');
            const errorModal = document.getElementById('checkout-error-modal');
            const errorList = document.getElementById('checkout-error-list');
            const closeBtn = document.getElementById('checkout-error-close');
            const okBtn = document.getElementById('checkout-error-ok');

            if (!form || !errorModal || !errorList) return;

            function openErrorModal(messages) {
                const items = [...new Set((messages || []).filter(Boolean))];
                if (!items.length) return;

                errorList.innerHTML = '';
                items.forEach(msg => {
                    const li = document.createElement('li');
                    li.className = 'flex items-start gap-2';

                    const dot = document.createElement('span');
                    dot.textContent = '•';

                    const text = document.createElement('span');
                    text.textContent = msg;

                    li.appendChild(dot);
                    li.appendChild(text);
                    errorList.appendChild(li);
                });
                errorModal.classList.remove('hidden');
                errorModal.classList.add('flex');
            }

            function closeErrorModal() {
                errorModal.classList.add('hidden');
                errorModal.classList.remove('flex');
            }

            closeBtn?.addEventListener('click', closeErrorModal);
            okBtn?.addEventListener('click', closeErrorModal);
            errorModal.addEventListener('click', function (e) {
                if (e.target === errorModal) closeErrorModal();
            });

            const serverErrors = @json($checkoutErrors);
            if (Array.isArray(serverErrors) && serverErrors.length) {
                openErrorModal(serverErrors);
            }

            form.addEventListener('submit', function (e) {
                const clientErrors = [];
                const requiredFields = Array.from(
                    form.querySelectorAll('input[required], textarea[required], select[required]')
                ).filter(field => field.form === form);

                requiredFields.forEach(field => {
                    const type = (field.type || '').toLowerCase();
                    const label = field.dataset.label || field.name || 'Bu alan';

                    if (type === 'checkbox') {
                        if (!field.checked) clientErrors.push(`${label} zorunludur.`);
                        return;
                    }

                    if (!String(field.value || '').trim()) {
                        clientErrors.push(`${label} zorunludur.`);
                    }
                });

                const emailInput = form.querySelector('input[name="billing_email"]');
                if (emailInput && emailInput.value) {
                    const emailValue = String(emailInput.value).trim();
                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailPattern.test(emailValue)) {
                        clientErrors.push('Lütfen geçerli bir e-posta adresi girin.');
                    }
                }

                if (clientErrors.length > 0) {
                    e.preventDefault();
                    openErrorModal(clientErrors);
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('paytr-modal');
            const closeBtn = document.getElementById('paytr-modal-close');
            const shouldOpen = @json($paytrOpen);

            if (!modal) return;

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            closeBtn?.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });

            if (shouldOpen) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        });
    </script>

    <!-- Checkout Area End -->

@endsection
