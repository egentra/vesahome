<!-- MINI CART POPUP -->
<div
    class="hdr_cart_popup w-80 md:w-96 absolute z-50 top-full right-0 sm:right-20 xl:right-11 bg-white dark:bg-title py-5 md:py-[30px] pl-5 md:pl-[30px] pr-[10px] md:pr-[15px] border border-primary">
    <h4 class="font-medium leading-none dark:text-white mb-4 text-xl md:text-2xl">
        {{ __('auth.i_cart') }} ({{ $miniCartCount ?? 0 }})
    </h4>

    <div class="pr-4 md:pr-5 wishlist-item max-h-[360px] overflow-y-auto">
        @forelse(($miniCartItems ?? collect()) as $item)
            @php
                $locale = app()->getLocale();
                $product = $item->product;
                $segment = config('locales.route_segments.product.' . $locale)
                    ?? config('locales.route_segments.product')[$locale]
                    ?? 'product';

                $productSlug = $product->slug[$locale]
                    ?? $product->slug[config('app.fallback_locale')]
                    ?? null;

                $productUrl = $productSlug
                    ? route('product.show', ['locale' => $locale, 'segment' => $segment, 'product' => $productSlug])
                    : '#';

                $variant = [];
                if (!empty($item->size)) {
                    $variant[] = $item->size;
                }
                if (!empty($item->color)) {
                    $variant[] = $item->color;
                }
                if (!empty($item->is_custom_size)) {
                    $variant[] = $item->custom_width_cm . 'x' . $item->custom_length_cm . ' cm';
                }
                $variantText = implode(' / ', $variant);

                $productName = $product->name_translated ?? $product->name ?? $item->product_title ?? 'Product';
                $qty = max(1, (int) ($item->quantity ?? 1));
                // carts.total_price zaten "satır toplamı" (adet dahil) olarak kaydediliyor.
                $lineTotal = (float) ($item->total_price ?? 0);
                // unit_price bazı eski kayıtlarda boş olabilir; satır toplamından türet.
                $unitPrice = (float) ($item->unit_price ?? ($qty > 0 ? ($lineTotal / $qty) : 0));
                $currency = $item->currency ?? 'TRY';
                $image = $item->image ? asset($item->image) : asset('assets/img/no-image.png');
            @endphp

            <div class="flex items-center gap-[15px] relative pb-[15px] mb-[15px] border-b border-bdr-clr dark:border-bdr-clr-drk">
                <a href="{{ $productUrl }}" class="shrink-0">
                    <img class="w-[70px] h-[70px] object-cover rounded-md" src="{{ $image }}" alt="{{ $productName }}">
                </a>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        @if($variantText !== '')
                            <span class="text-[14px] md:text-[15px] leading-none block truncate">{{ $variantText }}</span>
                            <span class="w-[6px] h-[6px] rounded-full bg-primary"></span>
                        @endif
                        <span class="text-[14px] md:text-[15px] leading-none block">
                            {{ number_format($lineTotal, 2) }} {{ $currency }}
                        </span>
                    </div>

                    <h6 class="text-base md:text-lg font-semibold leading-none mt-3 truncate">
                        <a href="{{ $productUrl }}">{{ $productName }}</a>
                    </h6>

                    <span class="text-[13px] md:text-[14px] leading-none block mt-2 text-paragraph dark:text-gray-300">
                        {{ $qty }} x {{ number_format($unitPrice, 2) }} {{ $currency }}
                    </span>
                </div>

                <button type="button"
                    aria-label="{{ __('auth.remove_from_cart') }}"
                    class="w-6 h-6 flex items-center justify-center bg-title dark:bg-white bg-opacity-10 dark:bg-opacity-10 group duration-300 hover:bg-primary dark:hover:bg-primary">
                    <svg class="fill-current text-title dark:text-white duration-300 group-hover:text-white"
                        width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0.636719 1.56306L1.56306 0.636719L4.98839 4.06204L8.41371 0.636719L9.31851 1.54152L5.89319 4.96685L9.3616 8.43526L8.43526 9.3616L4.96685 5.89319L1.54152 9.31851L0.636719 8.41371L4.06204 4.98839L0.636719 1.56306Z" />
                    </svg>
                </button>
            </div>
        @empty
            <div class="text-center text-gray-500 py-12">
                {{ __('auth.cart_clean') }}
            </div>
        @endforelse
    </div>

    <div class="mt-6 md:mt-8">
        <div class="flex items-center justify-between mb-4">
            <span class="text-base font-medium">{{ __('ui.ara_toplam') }}</span>
            <span class="text-lg font-semibold text-primary">
                {{ number_format((float) ($miniCartTotal ?? 0), 2) }} {{ $miniCartItems->first()->currency ?? 'TRY' }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('cart.page', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm w-full text-center"
                data-text="{{ __('auth.cart') }}">
                <span>{{ __('auth.cart') }}</span>
            </a>
            <a href="{{ route('checkout.index', ['locale' => app()->getLocale()]) }}" class="btn btn-solid btn-sm w-full text-center"
                data-text="{{ __('auth.checkout') }}">
                <span>{{ __('auth.checkout') }}</span>
            </a>
        </div>
    </div>
</div>
