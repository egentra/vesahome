<!-- WishList -->
<button class="relative hdr_wishList_btn">
    <span
        class="absolute w-[22px] h-[22px] bg-secondary -top-[10px] -right-[11px] rounded-full flex items-center justify-center text-xs leading-none text-white">
        {{ $miniWishlistCount ?? 0 }}
    </span>
    <svg class="fill-current text-title dark:text-white w-[22px] sm:w-[25px]" viewBox="0 0 25 21" fill="none"
        xmlns="http://www.w3.org/2000/svg">
        <path
            d="M17.9005 0.591797C15.9541 0.591797 14.2479 1.45969 12.9662 3.10171C12.7953 3.3207 12.6429 3.53979 12.5079 3.75198C12.3728 3.53974 12.2205 3.3207 12.0496 3.10171C10.7679 1.45969 9.06162 0.591797 7.11524 0.591797C3.43837 0.591797 0.808594 3.67049 0.808594 7.36477C0.808594 11.589 4.27071 15.5701 12.0343 20.2733C12.1798 20.3614 12.3439 20.4055 12.5079 20.4055C12.6719 20.4055 12.8359 20.3615 12.9815 20.2733C20.7451 15.5702 24.2072 11.589 24.2072 7.36482C24.2072 3.67246 21.5795 0.591797 17.9005 0.591797ZM19.9642 12.6247C18.3479 14.4281 15.9055 16.327 12.5079 18.4205C9.11029 16.327 6.66784 14.4281 5.05155 12.6247C3.42654 10.8115 2.63661 9.09096 2.63661 7.36482C2.63661 4.70487 4.43419 2.41981 7.11524 2.41981C8.48059 2.41981 9.64476 3.01346 10.5754 4.1843C11.3196 5.12066 11.6332 6.08754 11.6354 6.09444C11.7544 6.47626 12.108 6.73634 12.5079 6.73634C12.9079 6.73634 13.2614 6.47631 13.3805 6.09444C13.3834 6.08521 13.6875 5.14849 14.4072 4.22644C15.3429 3.02762 16.5183 2.41976 17.9005 2.41976C20.5844 2.41976 22.3792 4.70702 22.3792 7.36477C22.3792 9.09092 21.5892 10.8114 19.9642 12.6247Z" />
    </svg>
</button>

<div
    class="wishlist_popup w-80 md:w-96 absolute z-50 top-full right-0 sm:right-20 xl:right-11 bg-white dark:bg-title py-5 md:py-[30px] pl-5 md:pl-[30px] pr-[10px] md:pr-[15px] border border-primary">
    <h4 class="font-medium leading-none dark:text-white mb-4 text-xl md:text-2xl">
        {{ __('ui.wishlist') }} ({{ $miniWishlistCount ?? 0 }})
    </h4>

    <div class="pr-4 md:pr-5 wishlist-item max-h-[360px] overflow-y-auto">
        @forelse(($miniWishlistItems ?? collect()) as $item)
            @php
                $locale = app()->getLocale();
                $product = $item->product;
                $detail = $item->productDetail;

                $segment = config('locales.route_segments.product.' . $locale)
                    ?? config('locales.route_segments.product')[$locale]
                    ?? 'product';

                $productSlug = $product->slug[$locale]
                    ?? $product->slug[config('app.fallback_locale')]
                    ?? ($product->slug_translated ?? null);

                $productUrl = $productSlug
                    ? route('product.show', ['locale' => $locale, 'segment' => $segment, 'product' => $productSlug])
                    : '#';

                $image = $detail?->image_url ?? asset('assets/img/no-image.png');
                $productName = $product->name_translated ?? $product->name ?? 'Product';
                $categoryName = $product->category?->name_translated ?? '';

                $currencySymbol = $detail?->getCurrencySymbol() ?? '₺';
                $basePrice = (float) ($detail?->discount_price ?? $detail?->price ?? 0);
            @endphp

            <div class="flex items-center gap-[15px] relative pb-[15px] mb-[15px] border-b border-bdr-clr dark:border-bdr-clr-drk">
                <a href="{{ $productUrl }}" class="shrink-0">
                    <img class="w-[70px] h-[70px] object-cover rounded-md" src="{{ $image }}" alt="{{ $productName }}">
                </a>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <span class="text-[14px] md:text-[15px] leading-none block truncate">
                            {{ $categoryName ?: 'Product' }}
                        </span>
                        <span class="w-[6px] h-[6px] rounded-full bg-primary"></span>
                        <span class="text-[14px] md:text-[15px] leading-none block">
                            {{ number_format($basePrice, 2) }} {{ $currencySymbol }}
                        </span>
                    </div>
                    <h6 class="text-base md:text-lg font-semibold leading-none mt-3 truncate">
                        <a href="{{ $productUrl }}">{{ $productName }}</a>
                    </h6>
                </div>

                <form method="POST"
                    action="{{ route('wishlist.remove', ['locale' => app()->getLocale(), 'id' => $item->id]) }}"
                    class="absolute top-0 right-0">
                    @csrf
                    <button type="submit"
                        aria-label="{{ __('auth.remove_from_wishlist') }}"
                        class="wishlist-remove-btn w-6 h-6 flex items-center justify-center bg-title dark:bg-white bg-opacity-10 dark:bg-opacity-10 group duration-300 hover:bg-primary dark:hover:bg-primary">
                        <svg class="fill-current text-title dark:text-white duration-300 group-hover:text-white"
                            width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M0.636719 1.56306L1.56306 0.636719L4.98839 4.06204L8.41371 0.636719L9.31851 1.54152L5.89319 4.96685L9.3616 8.43526L8.43526 9.3616L4.96685 5.89319L1.54152 9.31851L0.636719 8.41371L4.06204 4.98839L0.636719 1.56306Z" />
                        </svg>
                    </button>
                </form>
            </div>
        @empty
            <div class="text-center text-gray-500 py-12">
                Favori listeniz bos.
            </div>
        @endforelse
    </div>

    <div class="mt-6 md:mt-8">
        <a href="{{ route('wishlist.page', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm w-full"
            data-text="{{ __('ui.view_wishlist') }}">
            <span>{{ __('ui.view_wishlist') }}</span>
        </a>
    </div>
</div>
