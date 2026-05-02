@extends('layouts.main')

@section('title', ($seo->seo_title ?? $product->name_translated) . ' | ' . config('app.name'))

@section('meta_keywords', isset($seo->seo_keywords) ? implode(',', $seo->seo_keywords) : '')

@section('meta_description', $seo->seo_description ?? '')

@section('content')




    <!-- Banner Start -->
    <div class="bg-[#F8F5F0] dark:bg-dark-secondary py-5 md:py-[30px]">
        <div class="container-fluid">
            <ul
                class="flex items-center gap-[10px] text-base md:text-lg leading-none font-normal text-title dark:text-white max-w-[1720px] mx-auto flex-wrap">
                <li><a href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li><a href="{{ url(app()->getLocale() . '/products') }}">{{ __('auth.shop') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ $product->name_translated }}</li>
            </ul>
        </div>
    </div>
    <!-- Banner End -->


    @php
        $detail = $product->details->first();

        // ✅ Görseller güvenli normalize
        $images = $detail?->images ?? [];
        if (is_string($images)) {
            $decoded = json_decode($images, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $images = $decoded;
            } else {
                $images = [$images];
            }
        } elseif (!is_array($images) || empty($images)) {
            $images = [$product->main_image ?? asset('assets/img/shortcode/product-card/pdct-01.jpg')];
        }

        // ✅ Fiyat, kategori, isim güvenli çekim
        $discountPercent = $detail?->discount_percent ?? null;
        $categoryNames = [];
        if ($product->relationLoaded('categories') && $product->categories->isNotEmpty()) {
            $categoryNames = $product->categories
                ->pluck('name_translated')
                ->filter()
                ->values()
                ->all();
        } elseif ($product->category) {
            $categoryNames[] = $product->category->name_translated
                ?? (is_array($product->category->name ?? null) ? reset($product->category->name) : ($product->category->name ?? ''));
        }
        $categoryNames = array_values(array_filter($categoryNames));
        if (empty($categoryNames)) {
            $categoryNames = ['Uncategorized'];
        }
        $categoryName = implode(', ', $categoryNames);

        $sku = $product->sku ?? ($detail->sku ?? 'N/A');
        $price = (float) ($detail?->price ?? 0);
        $discountPrice = $detail?->discount_price ? (float) $detail->discount_price : null;

        // ✅ Özellikler (array değilse boş diziye çevir)
        $sizes = is_array($product->attributes['sizes'] ?? null) ? $product->attributes['sizes'] : [];
        $colors = is_array($product->attributes['colors'] ?? null) ? $product->attributes['colors'] : [];

        // ✅ Etiketler: SEO keyword oncelikli, yoksa detay etiketleri
        $tags = collect($tags ?? [])
            ->filter(fn($tag) => is_string($tag) && trim($tag) !== '')
            ->map(fn($tag) => trim($tag))
            ->unique()
            ->values()
            ->all();

        if (empty($tags)) {
            $tags = $detail?->tags_translated ?? [];
        }

        $brand = $detail?->brand;

        // ✅ Ürün adı
        $productName = $product->name_translated ?? (is_array($product->name_translated ?? null) ? reset($product->name_translated) : ($product->name_translated ?? 'Unnamed'));
    @endphp

    <!-- Product Slider Start -->
    <div class="s-py-50" data-aos="fade-up">
        <div class="container-fluid">
            <div class="max-w-[1720px] mx-auto flex justify-between gap-10 flex-col lg:flex-row">
                <!-- Sol: Görseller -->
                <div class="w-full lg:w-[58%]">
                    <div class="relative product-dtls-wrapper">
                        @if($discountPercent)
                            <button
                                class="absolute top-5 left-0 p-2 !bg-[#E13939] text-lg leading-none text-white font-medium z-50">
                                -{{ $discountPercent }}%
                            </button>
                        @endif

                        <!-- Ana slider -->
                        <div class="product-dtls-slider">
                            @foreach($images as $index => $img)

                                @php
                                    $src = is_array($img) ? ($img['url'] ?? reset($img)) : $img;
                                    $src = is_string($src) && $src !== '' ? $src : 'assets/img/shortcode/product-card/pdct-01.jpg';

                                    $alt = $seo->image_alt_tags[$index] ?? $productName;
                                @endphp

                                <div>
                                    <img src="{{ asset($src) }}" class="w-full" alt="{{ $alt }}">
                                </div>

                            @endforeach
                        </div>

                        <!-- Thumbnail nav -->
                        <div class="product-dtls-nav">
                            @foreach($images as $index => $img)

                                @php
                                    $src = is_array($img) ? ($img['url'] ?? reset($img)) : $img;
                                    $src = is_string($src) && $src !== '' ? $src : 'assets/img/shortcode/product-card/pdct-01.jpg';

                                    $alt = $seo->image_alt_tags[$index] ?? $productName;
                                @endphp

                                <div>
                                    <img src="{{ asset($src) }}" alt="{{ $alt }}">
                                </div>

                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Sağ: Ürün bilgileri -->
                <div class="lg:max-w-[635px] w-full lg:sticky lg:top-28 lg:self-start">
                    <!-- Başlık ve fiyat -->

                    <!-- Başlık ve fiyat -->
                    <div class="pb-4 sm:pb-6 border-b border-bdr-clr dark:border-bdr-clr-drk">
                        <h2 class="font-semibold leading-none md:text-4xl">
                            {{ $productName }}
                        </h2>

                        <!-- Fiyat -->
                        <div class="flex gap-4 items-center mt-[15px]">
                            @if($discountPrice)
                                <span
                                    id="product-old-price"
                                    data-base-old="{{ number_format((float) $price, 4, '.', '') }}"
                                    class="text-lg sm:text-xl leading-none pb-[5px] text-title line-through pl-2 inline-block dark:text-white">
                                    {{ number_format((float) $price, 2) }} {{ $detail->getCurrencySymbol() }}
                                </span>

                                <span id="product-current-price"
                                    data-base-current="{{ number_format((float) $discountPrice, 4, '.', '') }}"
                                    data-symbol="{{ $detail->getCurrencySymbol() }}"
                                    class="text-2xl sm:text-3xl text-primary leading-none block">
                                    {{ number_format((float) $discountPrice, 2) }} {{ $detail->getCurrencySymbol() }}
                                </span>
                            @else
                                <span id="product-current-price"
                                    data-base-current="{{ number_format((float) $price, 4, '.', '') }}"
                                    data-symbol="{{ $detail->getCurrencySymbol() }}"
                                    class="text-2xl sm:text-3xl text-primary leading-none block">
                                    {{ number_format((float) $price, 2) }} {{ $detail->getCurrencySymbol() }}
                                </span>
                            @endif
                        </div>

                        <!-- 🔹 CountDown (Sadece indirim varsa ve süresi dolmamışsa göster) -->
                        @if($discountPrice && isset($product->details[0]->discount_expires_at) && $product->details[0]->discount_expires_at)
                            @php
                                $expiresAt = optional($product->details[0]->discount_expires_at)
                                    ? $product->details[0]->discount_expires_at->toIso8601String()
                                    : null;
                            @endphp
                            <div class="mt-5 md:mt-7 flex items-center gap-4 flex-wrap countdown-wrapper"
                                id="countdown-section">
                                <h4 class="text-xl md:text-[22px] font-semibold !leading-none countdown-title">
                                    {{ __('auth.hurry_up') }}
                                </h4>

                                <div class="overflow-auto">
                                    <div
                                        class="py-2 px-4 bg-[#FAF2F2] rounded-[51px] flex items-center gap-2 w-auto countdown-box">
                                        <svg class="w-[15px]" height="20" viewBox="0 0 15 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12.6923 7.59087C12.6383 7.52329 12.573 7.53657 12.5387 7.55036C12.51 7.562 12.4442 7.59919 12.4533 7.69239C12.4642 7.80431 12.4704 7.91841 12.4715 8.03157C12.4764 8.50102 12.2881 8.96094 11.9549 9.2934C11.6238 9.62371 11.1884 9.80168 10.7247 9.79652C10.0913 9.78844 9.56601 9.45809 9.20551 8.84118C8.90742 8.33106 9.03844 7.67313 9.17715 6.97654C9.25832 6.5688 9.34227 6.14716 9.34227 5.74588C9.34227 2.62132 7.24173 0.818669 5.98962 0.0222265C5.96373 0.00578123 5.93908 0 5.91724 0C5.88173 0 5.85361 0.0153124 5.83974 0.0246874C5.81287 0.0428905 5.76986 0.0843747 5.78369 0.157812C6.26228 2.69929 4.83478 4.22783 3.32346 5.84611C1.76566 7.51419 0 9.40485 0 12.8147C0 16.7767 3.22331 20 7.18532 20C10.4475 20 13.3237 17.7256 14.1796 14.4692C14.7633 12.2487 14.1517 9.42031 12.6923 7.59087Z"
                                                fill="#E13939" />
                                        </svg>

                                        <h6 class="text-lg font-medium leading-none !text-[#E13939] whitespace-nowrap">
                                            {{ __('auth.finish') }}:
                                        </h6>

                                        <div id="countdown-timer" class="text-lg font-semibold text-[#E13939]"
                                            data-end-time="{{ $expiresAt }}" data-label-day="{{ __('auth.day') }}"
                                            data-label-hour="{{ __('auth.hour') }}" data-label-minute="{{ __('auth.minute') }}"
                                            data-label-remaining="{{ __('auth.remaining') }}">
                                            ...
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Ürün Açıklaması -->
                        @if(!empty($seo->short_description) || $product->description_translated)
                            <p class="sm:text-lg mt-5 md:mt-7">
                                {{ $seo->short_description ?? $product->description_translated }}
                            </p>
                        @endif
                    </div>




                    <!-- SKU / Category / Size / Color -->
                    <div class="py-6 border-y border-bdr-clr dark:border-bdr-clr-drk space-y-6" data-aos="fade-up"
                        data-aos-delay="200">

                        {{-- Ürün bilgisi --}}
                        <div class="grid gap-3 sm:flex sm:flex-wrap sm:items-center sm:gap-x-8 sm:gap-y-3">
                            <div class="flex items-center gap-2 text-title dark:text-white">
                                <span class="text-sm font-medium opacity-70">{{ __('auth.sku') }}:</span>
                                <span class="text-sm sm:text-base font-semibold">{{ $sku }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-title dark:text-white">
                                <span class="text-sm font-medium opacity-70">{{ __('auth.category') }}:</span>
                                <span class="text-sm sm:text-base font-semibold">{{ $categoryName }}</span>
                            </div>
                        </div>

                        @php
                            $detailSizes = $product->details->pluck('size')->filter()->unique()->values()->toArray();
                            $detailColors = $product->details->pluck('color')->filter()->unique()->values()->toArray();

                            $sizes = !empty($detailSizes)
                                ? $detailSizes
                                : (is_array($product->attributes['sizes'] ?? null)
                                    ? $product->attributes['sizes']
                                    : []);

                            $colors = !empty($detailColors)
                                ? $detailColors
                                : (is_array($product->attributes['colors'] ?? null)
                                    ? $product->attributes['colors']
                                    : []);
                        @endphp

                        <!-- Adet -->
                        <div class="py-4 sm:py-6 border-b border-bdr-clr dark:border-bdr-clr-drk" data-aos="fade-up"
                            data-aos-delay="200">
                            <div class="space-y-3">
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-medium text-title/70 dark:text-white/70">{{ __('ui.piece') }}:</span>
                                </div>

                                <div class="inc-dec inline-flex w-fit items-center gap-2 rounded-xl border border-[#E3E5E6] dark:border-white/10 bg-[#FAFAFA] dark:bg-title px-2 py-2">
                                    <button type="button"
                                        class="pd-qty-dec w-10 h-10 rounded-lg bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-white/10 flex items-center justify-center text-title dark:text-white hover:bg-primary hover:text-white hover:border-primary transition"
                                        aria-label="-1">-</button>
                                    <input id="qtyInput"
                                        class="w-14 text-center bg-transparent text-base sm:text-lg text-title dark:text-white font-semibold tabular-nums outline-none"
                                        type="number" min="1" step="1" value="1" inputmode="numeric">
                                    <button type="button"
                                        class="pd-qty-inc w-10 h-10 rounded-lg bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-white/10 flex items-center justify-center text-title dark:text-white hover:bg-primary hover:text-white hover:border-primary transition"
                                        aria-label="+1">+</button>
                                </div>
                            </div>
                        </div>


                        {{-- ============================= --}}
                        {{-- SABİT ÖLÇÜ SEÇİMİ --}}
                        {{-- ============================= --}}
                        @php
                            $fixedSizes = collect($productSizes ?? [])
                                ->filter(fn($s) => !empty($s['height_cm']));
                        @endphp

                        @if($fixedSizes->count() > 0)
                            <style>
                                .product-size-picker .size-option:checked + .size-chip {
                                    background-color: #bb976d !important;
                                    border-color: #bb976d !important;
                                    color: #ffffff !important;
                                    box-shadow: 0 12px 28px rgba(187, 151, 109, 0.4) !important;
                                    transform: translateY(-1px) scale(1.03) !important;
                                }

                                .product-size-picker .size-option:checked + .size-chip .size-chip-check {
                                    opacity: 1 !important;
                                    transform: scale(1) !important;
                                }
                            </style>

                            <div class="product-size-picker grid gap-3 sm:flex sm:items-center sm:gap-4 flex-wrap">

                                <h6 class="text-lg font-medium text-title dark:text-white">
                                    {{ __('auth.size') ?? 'Size' }} :
                                </h6>

                                <div class="flex flex-wrap gap-3">

                                    @foreach($fixedSizes as $size)
                                        @php
                                            $width = (float) ($size['width_cm'] ?? 0);
                                            $height = (float) ($size['height_cm'] ?? 0);
                                            $m2 = ($width > 0 && $height > 0) ? (($width * $height) / 10000) : 0;
                                        @endphp
                                        <label class="group cursor-pointer select-none">
                                            <input type="radio" name="product_size_id" value="{{ $size['id'] }}"
                                                data-width="{{ number_format($width, 2, '.', '') }}"
                                                data-height="{{ number_format($height, 2, '.', '') }}"
                                                data-m2="{{ number_format($m2, 4, '.', '') }}"
                                                class="peer hidden size-option">
                                            <span
                                                class="size-chip relative inline-flex items-center justify-center rounded-xl border border-[#E3E5E6] dark:border-white/10 bg-white dark:bg-dark-secondary px-4 pr-9 py-2 text-sm font-semibold text-title dark:text-white transition-all duration-200
                                                hover:border-primary hover:text-primary hover:-translate-y-[1px]
                                                peer-checked:border-primary peer-checked:bg-primary peer-checked:text-white peer-checked:shadow-[0_10px_24px_rgba(187,151,109,.35)] peer-checked:scale-[1.03]">
                                                {{ $size['label'] }}
                                                <span class="size-chip-check absolute right-2 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-white/20 flex items-center justify-center
                                                    opacity-0 scale-75 transition-all duration-200 peer-checked:opacity-100 peer-checked:scale-100">
                                                    <svg viewBox="0 0 20 20" class="w-3 h-3 text-white fill-current" aria-hidden="true">
                                                        <path d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.07 7.13a1 1 0 0 1-1.42 0L4.29 9.904a1 1 0 1 1 1.414-1.414l3.226 3.226 6.364-6.42a1 1 0 0 1 1.41-.006z"/>
                                                    </svg>
                                                </span>
                                            </span>
                                        </label>
                                    @endforeach

                                </div>
                            </div>

                        @endif



                        {{-- ============================= --}}
                        {{-- ÖZEL ÖLÇÜ (Custom Cut) --}}
                        {{-- ============================= --}}

                        @php
                            $rollSizes = collect($productSizes ?? [])
                                ->filter(fn($s) => empty($s['height_cm']));
                        @endphp

                        @if($rollSizes->count() > 0)

                            <div
                                id="customSizeSection"
                                class="mt-8"
                                data-roll-widths='@json($rollSizes->pluck("width_cm")->map(fn($v) => (float) $v)->values())'>

                                <h6 class="text-lg font-medium text-title dark:text-white mb-3">
                                    {{ __('ui.custom_cut') ?? 'Custom Size' }}
                                </h6>

                                <div class="grid sm:grid-cols-2 gap-4">

                                    {{-- GENİŞLİK --}}
                                    <div>
                                        <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                            {{ __('ui.width_cm') ?? 'Width (cm)' }}
                                        </label>

                                        <input id="customWidthInput"
                                            class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-gray-700 text-title dark:text-white focus:border-primary p-4 outline-none duration-300 rounded-xl"
                                            type="number" inputmode="numeric" min="1" step="1" placeholder="80">
                                    </div>

                                    {{-- UZUNLUK --}}
                                    <div>
                                        <label class="text-base md:text-lg text-title dark:text-white mb-2 block">
                                            {{ __('ui.length_cm') ?? 'Length (cm)' }}
                                        </label>

                                        <input id="customLengthInput"
                                            class="w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-gray-700 text-title dark:text-white focus:border-primary p-4 outline-none duration-300 rounded-xl"
                                            type="number" inputmode="numeric" min="1" step="1" placeholder="250">
                                    </div>

                                </div>

                                {{-- HESAPLANAN FİYAT --}}
                                <div id="customPriceBox" class="mt-4 hidden rounded-xl border border-primary/30 bg-primary/5 p-4">
                                    <p class="text-lg font-semibold text-primary">
                                        {{ __('ui.calculated_price') ?? 'Calculated Price' }}:
                                        <span id="customPriceValue">0</span> {{ $currency }}
                                    </p>
                                    <p id="customPriceMeta" class="mt-1 text-sm text-title/80 dark:text-white/70"></p>
                                    <p id="customPriceError" class="mt-1 hidden text-sm font-medium text-red-600 dark:text-red-400"></p>
                                </div>

                            </div>

                        @endif
                        {{-- RENK SEÇİMİ --}}
                        @if(!empty($colors))
                            <div class="grid gap-3 sm:flex sm:items-center sm:gap-4 flex-wrap">
                                <h6 class="text-lg font-medium text-title dark:text-white">
                                    {{ __('auth.color') }} :
                                </h6>

                                <div class="flex gap-3 items-center flex-wrap">
                                    @foreach($colors as $color)
                                        @php
                                            $clr = is_array($color)
                                                ? ($color['hex'] ?? ($color['name'] ?? '#999'))
                                                : (Str::startsWith($color, '#') ? $color : $color);
                                        @endphp

                                        <label class="cursor-pointer" title="{{ is_array($color) ? ($color['name'] ?? $clr) : $clr }}">
                                            <input type="radio" name="color" value="{{ $clr }}" class="hidden peer">
                                            <span
                                                class="w-7 h-7 border rounded-full flex items-center justify-center p-[3px] hover:scale-110 transition
                                                peer-checked:ring-2 peer-checked:ring-primary peer-checked:ring-offset-2 peer-checked:ring-offset-white dark:peer-checked:ring-offset-title"
                                                style="border-color: {{ $clr }}">
                                                <span class="w-full h-full rounded-full"
                                                    style="background-color: {{ $clr }}"></span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Sepete/Favoriye ekle -->
                        <div class="pt-4 sm:pt-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full lg:w-auto">
                                <form action="{{ route('cart.add', app()->getLocale()) }}" method="POST"
                                    class="add-to-cart-form w-full">
                                    @csrf

                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="product_detail_id" value="{{ $detail->id }}">
                                    <input type="hidden" name="quantity" id="cart_qty" value="1">

                                    {{-- Eğer varyant seçimi varsa bunlar JS ile doldurulur --}}
                                    <input type="hidden" name="size" id="cart_size">
                                    <input type="hidden" name="color" id="cart_color">

                                    {{-- Özel kesim varsa --}}
                                    <input type="hidden" name="is_custom_size" id="cart_is_custom">
                                    <input type="hidden" name="custom_width_cm" id="cart_width">
                                    <input type="hidden" name="custom_length_cm" id="cart_length">
                                    <input type="hidden" name="product_size_id" id="cart_size_id">

                                    <button type="submit" class="btn btn-solid w-full" data-text="{{ __('auth.add_to_cart') }}">
                                        <span>{{ __('auth.add_to_cart') }}</span>
                                    </button>
                                </form>
                                <a href="#" class="btn btn-outline w-full text-center" data-text="{{ __('auth.add_to_wishlist') }}">
                                    <span>{{ __('auth.add_to_wishlist') }}</span>
                                </a>
                            </div>

                            @if(($ar['enabled'] ?? false) === true)
                                <div class="pt-3">
                                    <button type="button"
                                        id="openArAction"
                                        data-ar-url="{{ $ar['ar_view_url'] }}"
                                        class="btn btn-theme-outline w-full sm:w-auto"
                                        data-text="{{ __('ar.view_at_home') }}">
                                        <span>{{ __('ar.view_at_home') }}</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Etiketler -->
                    <div class="py-4 sm:py-6 border-b border-bdr-clr dark:border-bdr-clr-drk">

                        <h4 class="font-medium leading-none text-2xl">
                            {{ __('auth.tags') }} :
                        </h4>

                        <div class="flex flex-wrap gap-[10px] md:gap-[15px] mt-5 md:mt-6">

                            @forelse($tags as $tag)

                                @php
                                    $tagSlug = \Illuminate\Support\Str::slug($tag);
                                @endphp
                                <a class="btn btn-theme-outline btn-xs"
                                    href="{{ route('product.tag', ['locale' => app()->getLocale(), 'slug' => $tagSlug]) }}" data-text="{{ $tag }}">

                                    <span>{{ $tag }}</span>
                                </a>
                            @empty
                                <span class="text-gray-500 text-sm">
                                    {{ __('No tags') }}
                                </span>
                            @endforelse

                        </div>
                    </div>

                    <!-- Paylaşım -->
                    <div class="pt-4 sm:pt-6" data-aos="fade-up" data-aos-delay="500">
                        @php
                            $shareUrl = route('product.show', [
                                'locale' => app()->getLocale(),
                                'segment' => config('locales.route_segments.product.' . app()->getLocale()),
                                'product' => $product->slug_translated,
                            ]);
                            $shareTitle = $productName;
                            $encodedUrl = urlencode($shareUrl);
                            $encodedTitle = urlencode($shareTitle);
                        @endphp
                        <div class="flex items-center gap-6">
                            <h6 class="font-normal text-lg">{{ __('auth.share') }} : </h6>
                            <div class="flex gap-6">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="text-paragraph duration-300 dark:text-white hover:text-primary dark:hover:text-primary">
                                    <svg class="fill-current" width="9" height="17" viewBox="0 0 9 17" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6.85187 2.88048H8.3125V0.327504C7.60589 0.249301 6.89543 0.211267 6.18454 0.213583C5.69283 0.185244 5.2009 0.265194 4.74322 0.447828C4.28554 0.630463 3.87319 0.911363 3.53508 1.27084C3.19696 1.63032 2.94126 2.05967 2.78589 2.52881C2.63052 2.99795 2.57925 3.49553 2.63567 3.98665V6.23546H0.3125V9.09033H2.63567V16.2674H5.4843V9.09033H7.7144L8.06849 6.23546H5.4843V4.26918C5.48543 3.44439 5.70674 2.88048 6.85187 2.88048Z" />
                                    </svg>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ $encodedUrl }}&text={{ $encodedTitle }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="text-paragraph duration-300 dark:text-white hover:text-primary dark:hover:text-primary">
                                    <svg class="fill-current" width="21" height="17" viewBox="0 0 21 17" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M20.3125 1.93807C19.56 2.26226 18.7641 2.47762 17.9495 2.5775C18.8075 2.07421 19.4491 1.27744 19.7528 0.338011C18.9492 0.809117 18.0701 1.14092 17.1534 1.31907C16.5909 0.726685 15.8612 0.315117 15.0591 0.137768C14.257 -0.0395802 13.4195 0.0254805 12.6553 0.324511C11.891 0.623542 11.2354 1.14273 10.7734 1.81471C10.3114 2.48668 10.0644 3.28041 10.0644 4.09289C10.061 4.40344 10.0927 4.7134 10.1589 5.017C8.52829 4.93856 6.93277 4.52093 5.47658 3.79139C4.02038 3.06186 2.73628 2.03683 1.70816 0.783282C1.18069 1.67484 1.01735 2.73179 1.25147 3.73836C1.48559 4.74493 2.09952 5.62522 2.96794 6.19953C2.31904 6.18223 1.68386 6.01099 1.11593 5.70024V5.74404C1.117 6.6799 1.44419 7.58683 2.04242 8.3122C2.64065 9.03756 3.4734 9.53706 4.40052 9.72665C4.04967 9.81785 3.68811 9.86253 3.32535 9.85951C3.06466 9.86431 2.8042 9.84131 2.54851 9.79089C2.81297 10.5956 3.3235 11.2993 4.00969 11.805C4.69587 12.3107 5.5239 12.5935 6.37955 12.6143C4.92709 13.7358 3.13616 14.3434 1.29315 14.3399C0.965406 14.3422 0.637852 14.3236 0.3125 14.2845C2.18785 15.4772 4.37257 16.1075 6.60256 16.0991C8.13765 16.1094 9.65951 15.8181 11.0798 15.2422C12.5 14.6662 13.7904 13.8171 14.8759 12.7441C15.9614 11.671 16.8204 10.3955 17.403 8.99161C17.9857 7.58769 18.2804 6.08333 18.27 4.56589C18.27 4.38632 18.27 4.21406 18.2552 4.04179C19.0647 3.47007 19.7619 2.75716 20.3125 1.93807Z" />
                                    </svg>
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($shareTitle . ' - ' . $shareUrl) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="text-paragraph duration-300 dark:text-white hover:text-primary dark:hover:text-primary">
                                    <svg class="fill-current" width="18" height="18" viewBox="0 0 32 32" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M27.29 4.71A15.82 15.82 0 0 0 16.03 0C7.19 0 .02 7.16.02 16c0 2.82.73 5.56 2.12 7.98L0 32l8.27-2.08A15.95 15.95 0 0 0 16.03 32h.01c8.84 0 16.01-7.16 16.01-16 0-4.27-1.66-8.29-4.76-11.29Zm-11.26 24.6h-.01a13.3 13.3 0 0 1-6.78-1.85l-.49-.29-4.91 1.23 1.31-4.79-.32-.49a13.24 13.24 0 0 1-2.05-7.11c0-7.35 5.98-13.33 13.35-13.33 3.56 0 6.9 1.39 9.41 3.91a13.2 13.2 0 0 1 3.91 9.42c0 7.35-5.99 13.33-13.42 13.33Zm7.31-9.99c-.4-.2-2.36-1.17-2.72-1.3-.36-.13-.63-.2-.9.2-.27.4-1.04 1.3-1.27 1.57-.24.27-.47.3-.87.1-.4-.2-1.67-.62-3.18-1.97-1.18-1.05-1.97-2.34-2.2-2.74-.23-.4-.02-.61.17-.8.17-.17.4-.47.6-.7.2-.24.27-.4.4-.67.13-.27.06-.5-.03-.7-.1-.2-.9-2.16-1.23-2.95-.32-.77-.64-.67-.9-.68h-.76c-.27 0-.7.1-1.07.5-.36.4-1.4 1.36-1.4 3.32s1.43 3.86 1.63 4.13c.2.27 2.8 4.27 6.78 5.99.95.41 1.7.66 2.28.84.96.3 1.83.26 2.52.16.77-.11 2.36-.97 2.69-1.9.33-.94.33-1.74.23-1.9-.1-.17-.36-.27-.76-.47Z" />
                                    </svg>
                                </a>
                                <a href="https://www.instagram.com/?url={{ $encodedUrl }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="text-paragraph duration-300 dark:text-white hover:text-primary dark:hover:text-primary">
                                    <svg class="fill-current" width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M17.6744 5.43486C17.6603 4.70332 17.5234 3.97955 17.2696 3.29456C17.0457 2.70824 16.7035 2.17572 16.265 1.73104C15.8265 1.28636 15.3012 0.93931 14.7229 0.712057C14.047 0.455155 13.3329 0.316424 12.6112 0.301775C11.678 0.257327 11.3823 0.24707 9.01876 0.24707C6.65526 0.24707 6.35954 0.257327 5.42966 0.298356C4.70792 0.31274 3.99386 0.45148 3.31803 0.708638C2.73547 0.931712 2.20843 1.28188 1.77422 1.73434C1.33244 2.17515 0.990246 2.70785 0.771257 3.2957C0.519468 3.97954 0.383746 4.70167 0.369845 5.43145C0.32262 6.37624 0.3125 6.67597 0.3125 9.0727C0.3125 11.4694 0.32262 11.768 0.363098 12.7094C0.377246 13.4409 0.514129 14.1647 0.767883 14.8497C0.99196 15.4361 1.33431 15.9687 1.77303 16.4134C2.21176 16.8581 2.73721 17.2051 3.31578 17.4322C3.99239 17.6893 4.70719 17.8281 5.42966 17.8425C6.35842 17.8835 6.65414 17.8938 9.01763 17.8938C11.3811 17.8938 11.6768 17.8835 12.6056 17.8425C13.3274 17.8282 14.0414 17.6895 14.7172 17.4322C15.296 17.2054 15.8216 16.8585 16.2604 16.4138C16.6991 15.9691 17.0414 15.4363 17.2651 14.8497C17.5185 14.1646 17.6554 13.4409 17.6699 12.7094C17.7104 11.768 17.7205 11.4683 17.7205 9.0727C17.7205 6.67711 17.7205 6.37738 17.6767 5.436L17.6744 5.43486ZM16.1115 12.6399C16.106 13.1992 16.0048 13.7533 15.8124 14.2776C15.6673 14.6582 15.4453 15.0038 15.1606 15.2923C14.876 15.5808 14.535 15.8058 14.1595 15.9529C13.6422 16.1476 13.0956 16.2501 12.5438 16.2561C11.6251 16.2971 11.3496 16.3074 9.02663 16.3074C6.70361 16.3074 6.42476 16.2971 5.50949 16.2561C4.95766 16.2505 4.41096 16.1479 3.89373 15.9529C3.51595 15.8122 3.17429 15.5871 2.89413 15.2942C2.60588 15.0096 2.38386 14.6635 2.24423 14.281C2.05182 13.7567 1.95025 13.2027 1.94401 12.6433C1.90353 11.7122 1.89341 11.433 1.89341 9.0784C1.89341 6.72384 1.90353 6.4412 1.94401 5.5135C1.94948 4.95417 2.05068 4.40005 2.2431 3.87579C2.38162 3.49439 2.60385 3.14989 2.89301 2.86832C3.17358 2.57595 3.51511 2.35088 3.8926 2.20959C4.40995 2.015 4.95658 1.91244 5.50837 1.90644C6.42701 1.86541 6.70249 1.85515 9.0255 1.85515C11.3485 1.85515 11.6274 1.86541 12.5426 1.90644C13.0945 1.91203 13.6412 2.0146 14.1584 2.20959C14.5362 2.35022 14.8779 2.57538 15.158 2.86832C15.4462 3.15288 15.6683 3.499 15.8079 3.88149C16.0009 4.40415 16.1036 4.95662 16.1115 5.51464C16.152 6.44576 16.1621 6.72498 16.1621 9.07954C16.1621 11.4341 16.152 11.7099 16.1115 12.641V12.6399Z" />
                                        <path
                                            d="M9.01976 4.53613C8.13511 4.53613 7.27032 4.80206 6.53476 5.3003C5.7992 5.79853 5.2259 6.5067 4.88736 7.33523C4.54881 8.16377 4.46023 9.07547 4.63282 9.95503C4.80541 10.8346 5.23141 11.6425 5.85695 12.2767C6.48249 12.9108 7.27948 13.3426 8.14713 13.5176C9.01479 13.6926 9.91414 13.6028 10.7314 13.2596C11.5488 12.9164 12.2473 12.3352 12.7388 11.5896C13.2303 10.8439 13.4926 9.96723 13.4926 9.07043C13.4923 7.86795 13.021 6.71481 12.1822 5.86453C11.3435 5.01425 10.2059 4.53643 9.01976 4.53613ZM9.01976 12.0112C8.446 12.0112 7.88513 11.8387 7.40807 11.5156C6.93101 11.1925 6.55918 10.7332 6.33961 10.1958C6.12005 9.65846 6.0626 9.06717 6.17454 8.49671C6.28647 7.92625 6.56275 7.40225 6.96846 6.99097C7.37417 6.57969 7.89107 6.29961 8.4538 6.18614C9.01653 6.07267 9.59982 6.13091 10.1299 6.35349C10.66 6.57607 11.1131 6.953 11.4318 7.43661C11.7506 7.92023 11.9207 8.48879 11.9207 9.07043C11.9204 9.85028 11.6147 10.5981 11.0707 11.1496C10.5267 11.701 9.78905 12.0109 9.01976 12.0112Z" />
                                        <path
                                            d="M14.7141 4.35722C14.7141 4.56674 14.6529 4.77156 14.5381 4.94577C14.4233 5.11999 14.2602 5.25576 14.0693 5.33594C13.8784 5.41613 13.6684 5.4371 13.4658 5.39623C13.2631 5.35535 13.077 5.25446 12.9309 5.10631C12.7849 4.95815 12.6854 4.76939 12.6451 4.5639C12.6048 4.3584 12.6254 4.14539 12.7045 3.95181C12.7836 3.75824 12.9175 3.5928 13.0892 3.47639C13.261 3.35999 13.463 3.29785 13.6696 3.29785C13.9466 3.29785 14.2123 3.40947 14.4082 3.60814C14.6041 3.80681 14.7141 4.07626 14.7141 4.35722Z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Product Slider End -->

    <!-- Description Start -->
    <div class="s-py-50">
        <div class="container-fluid">
            <div class="max-w-[985px] mx-auto">

                <!-- Nav Tabs -->
                <div class="product-dtls-navtab border-y border-bdr-clr dark:border-bdr-clr-drk">
                    <ul id="product-tab-nav" class="text-title dark:text-white text-base sm:text-lg lg:text-xl
                                                       flex leading-none gap-4 sm:gap-8 md:gap-14
                                                       justify-between sm:justify-start max-w-md sm:max-w-full">

                        <li class="tab-link active py-4 relative" data-tab="c1">
                            <button type="button" class="hover:text-primary transition">
                                {{ __('auth.descriptions') }}
                            </button>
                        </li>

                        <li class="tab-link py-4 relative" data-tab="c2">
                            <button type="button" class="hover:text-primary transition">
                                {{ __('auth.product_info') }}
                            </button>
                        </li>

                        <li class="tab-link py-4 relative" data-tab="c3">
                            <button type="button" class="hover:text-primary transition">
                                {{ __('auth.reviews') }}
                            </button>
                        </li>

                        <li class="tab-link py-4 relative" data-tab="c4">
                            <button type="button" class="hover:text-primary transition">
                                {{ __('auth.shipping') }}
                            </button>
                        </li>

                        <li class="tab-link py-4 relative" data-tab="c5">
                            <button type="button" class="hover:text-primary transition">
                                {{ __('auth.faq') ?? 'Sık Sorulan Sorular' }}
                            </button>
                        </li>

                    </ul>
                </div>

                <!-- Content -->
                <div id="product-tabs-content" class="mt-8">

                    <!-- DESCRIPTION -->
                    <div class="tab-pane" id="c1">
                        <p class="sm:text-lg">
                            {!! $seo->long_description ?? $product->description_translated !!}
                        </p>
                    </div>

                    <!-- PRODUCT INFO -->
                    <div class="tab-pane hidden mt-10" id="c2">

                        <div class="max-w-[680px]">
                            <ul class="grid gap-3 sm:text-lg">

                                <li>
                                    <strong>{{ __('auth.brands') }}:</strong>
                                    {{ $detail->brand->name_translated ?? '—' }}
                                </li>

                                <li>
                                    <strong>{{ __('auth.origin') }}:</strong>
                                    {{ $detail->brand->origin ?? 'Turkey' }}
                                </li>

                                <li>
                                    <strong>{{ __('auth.category') }}:</strong>
                                    {{ $categoryName }}
                                </li>

                                <li>
                                    <strong>{{ __('auth.stock') }}:</strong>
                                    {{ $detail->stock ?? '—' }}
                                </li>

                                <li>
                                    <strong>{{ __('auth.sku') }}:</strong>
                                    {{ $detail->sku ?? '—' }}
                                </li>

                            </ul>
                        </div>

                    </div>

                    <!-- REVIEW -->
                    <div class="tab-pane hidden mt-10" id="c3">
                        @include('includes.Shop.review')
                    </div>

                    <!-- SHIPPING -->
                    <div class="tab-pane hidden mt-10" id="c4">
                        @include('includes.Shop.shipping')
                    </div>

                    <!-- SHIPPING -->
                    <div class="tab-pane hidden mt-10" id="c5">
                        @include('includes.Shop.faq')
                    </div>

                </div>

            </div>
        </div>
    </div>
    <!-- Description End -->



    <!-- Related Products -->
    <div class="s-py-50-100">
        <div class="container-fluid">

            <div class="max-w-[547px] mx-auto text-center">
                <h6 class="text-2xl sm:text-3xl md:text-4xl font-bold">{{ __('auth.related_products') }}</h6>
                <p class="mt-3">{{ __('auth.related_products_description') }}</p>
            </div>

            <div class="max-w-[1720px] mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 pt-8">

                @foreach($relatedProducts as $related)

                            @php
                                $detail = $related->details->first();
                                if (!$detail)
                                    continue;

                                $image = $detail->image_url ?? asset('assets/img/shortcode/product-card/pdct-01.jpg');

                                $price = $detail->price ?? 0;
                                $discountPrice = $detail->discount_price;
                                $currency = $detail->getActiveCurrency();
                            @endphp

                            <div class="product-card">

                                <a href="{{ route('product.show', [
                        'locale' => app()->getLocale(),
                        'segment' => config('locales.route_segments.product.' . app()->getLocale()),
                        'product' => $related->slug_translated
                    ]) }}" class="block">

                                    <div class="relative">

                                        <img src="{{ $image }}" alt="{{ $related->name_translated }}" class="w-full rounded-xl">

                                        @if($discountPrice)
                                            <span class="absolute top-3 left-3 bg-primary text-white text-xs px-3 py-1 rounded">
                                                {{ __('auth.sale') }}
                                            </span>
                                        @endif

                                    </div>

                                </a>

                                <h5 class="mt-3 text-lg font-medium">
                                    <a href="{{ route('product.show', [
                        'locale' => app()->getLocale(),
                        'segment' => config('locales.route_segments.product.' . app()->getLocale()),
                        'product' => $related->slug_translated
                    ]) }}" class="hover:text-primary transition">
                                        {{ $related->name_translated }}
                                    </a>
                                </h5>

                                <p class="text-primary font-semibold mt-1">
                                    @if($discountPrice)
                                        <span class="text-primary font-semibold">
                                            {{ number_format($discountPrice, 2) }} {{ $currency }}
                                        </span>

                                        <span class="text-gray-400 line-through ml-2">
                                            {{ number_format($price, 2) }} {{ $currency }}
                                        </span>
                                    @else
                                        <span class="text-primary font-semibold">
                                            {{ number_format($price, 2) }} {{ $currency }}
                                        </span>
                                    @endif
                                </p>

                            </div>

                @endforeach
            </div>
        </div>
    </div>

    <div id="customSizeModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
        <div class="bg-white dark:bg-dark-secondary rounded-xl p-6 max-w-md w-full shadow-lg">

            <h3 class="text-lg font-semibold mb-3 text-title dark:text-white">
                {{ __('cart.custom_size_warning_title') }}
            </h3>

            <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
                {{ __('cart.custom_size_warning_text') }}
            </p>

            <div class="flex justify-end gap-3 mt-6">
                <button id="cancelCustomSize" class="btn btn-outline" data-text="{{ __('auth.cancel') }}">
                    {{ __('auth.cancel') }}
                </button>

                <button id="confirmCustomSize" class="btn btn-solid" data-text="{{ __('auth.continue') }}">
                    {{ __('auth.continue') }}
                </button>
            </div>


        </div>
    </div>

    @if(($ar['enabled'] ?? false) === true)
        <div id="arQrModal" class="fixed inset-0 z-[75] hidden items-center justify-center bg-black/55 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-white/10 p-5 shadow-2xl">
                <div class="flex items-center justify-between gap-3">
                    <h4 class="text-lg font-semibold text-title dark:text-white">{{ __('ar.scan_qr_title') }}</h4>
                    <button id="closeArQrModal" type="button" class="text-xl leading-none text-title dark:text-white">×</button>
                </div>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ __('ar.scan_qr_desc') }}</p>
                <div class="mt-4 rounded-xl border border-[#E3E5E6] dark:border-white/10 bg-white p-4 flex items-center justify-center">
                    <img src="{{ $ar['qr_url'] }}"
                         alt="{{ __('ar.qr_alt') }}"
                         class="w-64 h-64 object-contain"
                         loading="lazy">
                </div>
                <a href="{{ $ar['ar_view_url'] }}"
                   target="_blank"
                   rel="noopener"
                   class="mt-4 w-full inline-flex items-center justify-center h-11 rounded-lg bg-primary text-white font-semibold">
                    {{ __('ar.open_on_mobile') }}
                </a>
            </div>
        </div>
    @endif

    <div id="cartSuccessModal"
        class="fixed z-[70] hidden left-4 right-4 bottom-4 sm:left-auto sm:right-5 sm:bottom-5 sm:w-[400px] pointer-events-none">
        <div id="cartSuccessBox"
            class="pointer-events-auto relative rounded-2xl border border-[#E3E5E6] dark:border-white/10 bg-white dark:bg-dark-secondary p-4 sm:p-5 shadow-[0_12px_32px_rgba(0,0,0,.18)] transform translate-y-4 opacity-0 transition-all duration-300">
            <button id="closeCartSuccessX"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 dark:hover:text-white text-xl leading-none">
                ×
            </button>

            <div class="flex items-start gap-3 pr-8">
                <div id="cartSuccessIconWrap"
                    class="mt-0.5 w-10 h-10 shrink-0 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-lg font-bold">
                    ✓
                </div>
                <div class="min-w-0">
                    <h3 id="cartSuccessTitle" class="text-base font-semibold text-title dark:text-white">
                        {{ __('cart.added_success') }}
                    </h3>
                    <p id="cartSuccessDesc" class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                        {{ __('cart.product_added_desc') }}
                    </p>
                    <p id="cartSuccessInfo" class="mt-1 text-sm font-medium text-gray-700 dark:text-gray-200"></p>
                </div>
            </div>

            <div id="cartSuccessActions" class="mt-4 grid grid-cols-2 gap-2">
                <a href="{{ route('cart.page', ['locale' => app()->getLocale()]) }}"
                    class="inline-flex items-center justify-center h-10 rounded-lg bg-primary text-white text-sm font-semibold transition hover:opacity-90">
                    {{ __('cart.go_to_cart') }}
                </a>
                <button id="closeCartSuccess"
                    class="inline-flex items-center justify-center h-10 rounded-lg border border-[#E3E5E6] dark:border-white/10 text-sm font-semibold text-title dark:text-white transition hover:border-primary hover:text-primary">
                    {{ __('cart.continue_shopping') }}
                </button>
            </div>
        </div>
    </div>


    <!-- Related Product End -->

    @include('includes.Home.popup')

@endsection

@push('schema')
    @if(!empty($seo->schema_json))
        <script type="application/ld+json">
                                        {!! json_encode($seo->schema_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
                                        </script>
    @endif
@endpush

@push('scripts')
<script>
(function () {

    if (window.__cartScriptLoaded) return;
    window.__cartScriptLoaded = true;

    document.addEventListener("DOMContentLoaded", function () {

        const LANG = window.CART_LANG || {};
        const $ = (s) => document.querySelector(s);

        const form = $(".add-to-cart-form");
        if (!form) return;

        const confirmBtn = $('#confirmCustomSize');
        const cancelBtn = $('#cancelCustomSize');

        const qtyInput = document.getElementById('qtyInput');
        const hiddenQty = document.getElementById('cart_qty');
        const cartSuccessModal = document.getElementById('cartSuccessModal');
        const cartSuccessBox = document.getElementById('cartSuccessBox');
        const cartSuccessTitle = document.getElementById('cartSuccessTitle');
        const cartSuccessDesc = document.getElementById('cartSuccessDesc');
        const cartSuccessInfo = document.getElementById('cartSuccessInfo');
        const cartSuccessIconWrap = document.getElementById('cartSuccessIconWrap');
        const cartSuccessActions = document.getElementById('cartSuccessActions');
        const closeCartSuccess = document.getElementById('closeCartSuccess');
        const closeCartSuccessX = document.getElementById('closeCartSuccessX');
        const openArAction = document.getElementById('openArAction');
        const arQrModal = document.getElementById('arQrModal');
        const closeArQrModal = document.getElementById('closeArQrModal');

        let pendingSubmit = false;
        let cartToastTimer = null;

        const flashSuccessMessage = @json(session('success'));
        const flashErrorMessage = @json(session('error'));

        function hideCartToast() {
            if (!cartSuccessModal || !cartSuccessBox) return;
            cartSuccessBox.classList.add('opacity-0', 'translate-y-4');
            setTimeout(() => {
                cartSuccessModal.classList.add('hidden');
            }, 220);
        }

        function showCartToast({
            type = 'success',
            title = '',
            message = '',
            info = '',
            showActions = false,
            autoCloseMs = 3800
        } = {}) {
            if (!cartSuccessModal || !cartSuccessBox) return;

            if (cartToastTimer) {
                clearTimeout(cartToastTimer);
                cartToastTimer = null;
            }

            cartSuccessModal.classList.remove('hidden');
            requestAnimationFrame(() => {
                cartSuccessBox.classList.remove('opacity-0', 'translate-y-4');
            });

            if (cartSuccessTitle) {
                cartSuccessTitle.textContent = title || (type === 'success' ? '{{ __('cart.added_success') }}' : '{{ __('ui.uyari') }}');
            }
            if (cartSuccessDesc) {
                cartSuccessDesc.textContent = message || '';
            }
            if (cartSuccessInfo) {
                cartSuccessInfo.textContent = info || '';
                cartSuccessInfo.classList.toggle('hidden', !info);
            }

            if (cartSuccessActions) {
                cartSuccessActions.classList.toggle('hidden', !showActions);
            }

            if (cartSuccessIconWrap) {
                if (type === 'warning') {
                    cartSuccessIconWrap.className = 'mt-0.5 w-10 h-10 shrink-0 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-lg font-bold';
                    cartSuccessIconWrap.textContent = '!';
                } else {
                    cartSuccessIconWrap.className = 'mt-0.5 w-10 h-10 shrink-0 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-lg font-bold';
                    cartSuccessIconWrap.textContent = '✓';
                }
            }

            if (autoCloseMs > 0) {
                cartToastTimer = setTimeout(() => {
                    hideCartToast();
                }, autoCloseMs);
            }
        }

        /* -----------------------------
           QUANTITY SYNC
        ----------------------------- */
        const qtyWrap = qtyInput?.closest('.inc-dec');
        const decBtn = qtyWrap?.querySelector('.pd-qty-dec');
        const incBtn = qtyWrap?.querySelector('.pd-qty-inc');

        const normalizeQty = (raw) => {
            const val = parseInt(String(raw ?? '').replace(/[^\d]/g, ''), 10);
            return Number.isFinite(val) && val > 0 ? val : 1;
        };

        const syncQty = () => {
            if (!qtyInput || !hiddenQty) return;
            const qty = normalizeQty(qtyInput.value);
            qtyInput.value = String(qty);
            hiddenQty.value = String(qty);
        };

        if (qtyInput && hiddenQty) {
            qtyInput.addEventListener('input', () => {
                syncQty();
            });
            qtyInput.addEventListener('change', syncQty);
            syncQty();
        }

        decBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (!qtyInput) return;
            qtyInput.value = String(Math.max(1, normalizeQty(qtyInput.value) - 1));
            syncQty();
        });

        incBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (!qtyInput) return;
            qtyInput.value = String(normalizeQty(qtyInput.value) + 1);
            syncQty();
        });

        closeCartSuccess?.addEventListener('click', hideCartToast);
        closeCartSuccessX?.addEventListener('click', hideCartToast);

        function isMobileDevice() {
            return /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent || '')
                || window.matchMedia('(max-width: 1024px)').matches;
        }

        function closeArModal() {
            arQrModal?.classList.add('hidden');
            arQrModal?.classList.remove('flex');
        }

        if (openArAction) {
            openArAction.addEventListener('click', function () {
                const arUrl = this.dataset.arUrl;
                if (!arUrl) return;

                if (isMobileDevice()) {
                    window.location.href = arUrl;
                    return;
                }

                arQrModal?.classList.remove('hidden');
                arQrModal?.classList.add('flex');
            });
        }

        closeArQrModal?.addEventListener('click', closeArModal);
        arQrModal?.addEventListener('click', function (e) {
            if (e.target === arQrModal) closeArModal();
        });

        if (flashSuccessMessage) {
            showCartToast({
                type: 'success',
                title: '{{ __('cart.added_success') }}',
                message: flashSuccessMessage,
                showActions: true,
                autoCloseMs: 0
            });
        }
        if (flashErrorMessage) {
            showCartToast({
                type: 'warning',
                title: '{{ __('ui.uyari') }}',
                message: flashErrorMessage,
                showActions: false,
                autoCloseMs: 5000
            });
        }

        /* -----------------------------
           SIZE -> PRICE PREVIEW
        ----------------------------- */
        const currentPriceEl = document.getElementById('product-current-price');
        const oldPriceEl = document.getElementById('product-old-price');
        const sizeOptions = document.querySelectorAll('.size-option');
        const customWidthInput = document.getElementById('customWidthInput');
        const customLengthInput = document.getElementById('customLengthInput');
        const customSizeSection = document.getElementById('customSizeSection');
        const customPriceBox = document.getElementById('customPriceBox');
        const customPriceValue = document.getElementById('customPriceValue');
        const customPriceMeta = document.getElementById('customPriceMeta');
        const customPriceError = document.getElementById('customPriceError');
        const rollWidths = (() => {
            if (!customSizeSection?.dataset.rollWidths) return [];
            try {
                return JSON.parse(customSizeSection.dataset.rollWidths)
                    .map(v => parseFloat(v))
                    .filter(v => Number.isFinite(v) && v > 0)
                    .sort((a, b) => a - b);
            } catch (_) {
                return [];
            }
        })();

        function formatPrice(value) {
            const number = Number(value || 0);
            return number.toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function getCustomMeasureResult() {
            const width = parseFloat(customWidthInput?.value || '0');
            const length = parseFloat(customLengthInput?.value || '0');
            const hasAnyInput = (customWidthInput?.value || '').trim() !== '' || (customLengthInput?.value || '').trim() !== '';
            const isRollMode = rollWidths.length > 0 && width > 0;

            if (!hasAnyInput) {
                return { hasAnyInput: false, valid: false, squareMeter: 0, appliedWidth: 0, length: 0, isRollMode: false };
            }

            if (!width || !length || width <= 0 || length <= 0) {
                return { hasAnyInput: true, valid: false, squareMeter: 0, appliedWidth: 0, length: 0, isRollMode };
            }

            if (isRollMode) {
                const appliedWidth = rollWidths.find(rw => width <= rw);
                if (!appliedWidth) {
                    return {
                        hasAnyInput: true,
                        valid: false,
                        squareMeter: 0,
                        appliedWidth: 0,
                        length,
                        isRollMode: true,
                        maxWidth: rollWidths[rollWidths.length - 1] || 0,
                        width
                    };
                }

                return {
                    hasAnyInput: true,
                    valid: true,
                    squareMeter: (appliedWidth / 100) * (length / 100),
                    appliedWidth,
                    length,
                    isRollMode: true
                };
            }

            return {
                hasAnyInput: true,
                valid: true,
                squareMeter: (width / 100) * (length / 100),
                appliedWidth: width,
                length,
                isRollMode: false
            };
        }

        function updateDisplayedPricePreview() {
            if (!currentPriceEl) return;
            const baseCurrent = parseFloat(currentPriceEl.dataset.baseCurrent || '0');
            const baseOld = oldPriceEl ? parseFloat(oldPriceEl.dataset.baseOld || '0') : 0;
            const symbol = currentPriceEl.dataset.symbol || '';
            const customResult = getCustomMeasureResult();
            const hasCustom = customResult.valid;

            let multiplier = 1;
            if (hasCustom) {
                multiplier = customResult.squareMeter;
            } else {
                const selectedSize = document.querySelector('.size-option:checked');
                const m2 = parseFloat(selectedSize?.dataset.m2 || '0');
                multiplier = m2 > 0 ? m2 : 1;
            }

            const newCurrent = baseCurrent * multiplier;
            currentPriceEl.textContent = `${formatPrice(newCurrent)} ${symbol}`.trim();

            if (oldPriceEl) {
                const newOld = baseOld * multiplier;
                oldPriceEl.textContent = `${formatPrice(newOld)} ${symbol}`.trim();
            }

            if (customPriceBox && customPriceValue) {
                if (hasCustom) {
                    customPriceValue.textContent = formatPrice(newCurrent);
                    if (customPriceMeta) {
                        const m2Text = Number(customResult.squareMeter || 0).toFixed(4).replace('.', ',');
                        customPriceMeta.textContent = customResult.isRollMode
                            ? `{{ __('ui.uygulanan_en') }}: ${formatPrice(customResult.appliedWidth)} cm | {{ __('ui.boy') }}: ${formatPrice(customResult.length)} cm | ${m2Text} m²`
                            : `{{ __('ui.olcu') }}: ${formatPrice(customResult.appliedWidth)} x ${formatPrice(customResult.length)} cm | ${m2Text} m²`;
                    }
                    customPriceError?.classList.add('hidden');
                    customPriceBox.classList.remove('hidden');
                } else if (customResult.hasAnyInput) {
                    if (customPriceError && customResult.isRollMode && customResult.maxWidth && customResult.width > customResult.maxWidth) {
                        customPriceError.textContent = `{{ __('ui.maks_en') }} ${formatPrice(customResult.maxWidth)} {{ __('ui.cm_ol') }}`;
                        customPriceError.classList.remove('hidden');
                    } else {
                        customPriceError?.classList.add('hidden');
                    }
                    if (customPriceMeta) customPriceMeta.textContent = '';
                    customPriceBox.classList.remove('hidden');
                    customPriceValue.textContent = '0';
                } else {
                    customPriceBox.classList.add('hidden');
                    customPriceError?.classList.add('hidden');
                    if (customPriceMeta) customPriceMeta.textContent = '';
                }
            }
        }

        sizeOptions.forEach(option => {
            option.addEventListener('change', () => {
                if (customWidthInput) customWidthInput.value = '';
                if (customLengthInput) customLengthInput.value = '';
                updateDisplayedPricePreview();
            });
        });

        [customWidthInput, customLengthInput].forEach(input => {
            input?.addEventListener('input', () => {
                sizeOptions.forEach(opt => { opt.checked = false; });
                updateDisplayedPricePreview();
            });
        });

        updateDisplayedPricePreview();

        /* -----------------------------
           FORM SUBMIT
        ----------------------------- */
        form.addEventListener("submit", function (e) {
            syncQty();

            const selectedSize = document.querySelector('input[name="product_size_id"]:checked');
            const widthInput = $('#customWidthInput');
            const lengthInput = $('#customLengthInput');

            const hiddenIsCustom = $('#cart_is_custom');
            const hiddenWidth = $('#cart_width');
            const hiddenLength = $('#cart_length');
            const hiddenSizeId = $('#cart_size_id');

            let isCustom = false;

            /* -----------------------------
               VALIDATION
            ----------------------------- */
            const hasFixedSizeOptions = document.querySelectorAll('input[name="product_size_id"]').length > 0;
            const hasCustomSizeFields = !!(widthInput && lengthInput);
            const hasCustomSizeValues = !!(widthInput?.value && lengthInput?.value);

            if ((hasFixedSizeOptions || hasCustomSizeFields)
                && !selectedSize
                && !hasCustomSizeValues) {

                e.preventDefault();
                showCartToast({
                    type: 'warning',
                    title: '{{ __('ui.uyari') }}',
                    message: LANG.select_size || 'Ebat secilmelidir.',
                    showActions: false
                });
                return;
            }

            if (widthInput && lengthInput) {

                const w = widthInput.value;
                const l = lengthInput.value;

                if (w || l) {

                    if (!w || !l) {
                        e.preventDefault();
                        showCartToast({
                            type: 'warning',
                            title: '{{ __('ui.uyari') }}',
                            message: LANG.custom_size_error || 'Ozel olcude en ve boy birlikte girilmelidir.',
                            showActions: false
                        });
                        return;
                    }

                    if (parseFloat(w) <= 0 || parseFloat(l) <= 0) {
                        e.preventDefault();
                        showCartToast({
                            type: 'warning',
                            title: '{{ __('ui.uyari') }}',
                            message: LANG.custom_size_zero || 'Olcu degerleri sifirdan buyuk olmalidir.',
                            showActions: false
                        });
                        return;
                    }

                    isCustom = true;
                }
            }

            /* -----------------------------
               HIDDEN INPUTLAR
            ----------------------------- */
            if (hiddenIsCustom) hiddenIsCustom.value = isCustom ? 1 : 0;
            if (hiddenWidth) hiddenWidth.value = isCustom ? widthInput.value : "";
            if (hiddenLength) hiddenLength.value = isCustom ? lengthInput.value : "";
            if (hiddenSizeId) hiddenSizeId.value = selectedSize ? selectedSize.value : "";

            /* -----------------------------
               CUSTOM MODAL
            ----------------------------- */
            if (isCustom && !pendingSubmit) {
                e.preventDefault();

                const modal = document.getElementById('customSizeModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }

                return;
            }

        });

        /* -----------------------------
           MODAL BUTTONLARI
        ----------------------------- */
        confirmBtn?.addEventListener('click', function () {

            pendingSubmit = true;

            const modal = document.getElementById('customSizeModal');
            modal?.classList.add('hidden');

            form.submit(); // reload
        });

        cancelBtn?.addEventListener('click', function () {
            document.getElementById('customSizeModal')?.classList.add('hidden');
        });

        /* ---------------------------------------------------------
           TABS
        --------------------------------------------------------- */
        const tabs = document.querySelectorAll("#product-tab-nav .tab-link");
        const panes = document.querySelectorAll("#product-tabs-content .tab-pane");

        /* ---------------------------------------------------------
   ⏱ COUNTDOWN
--------------------------------------------------------- */
const countdown = document.getElementById('countdown-timer');

if (countdown && countdown.dataset.endTime) {

    const end = new Date(countdown.dataset.endTime).getTime();

    const labelDay = countdown.dataset.labelDay || 'd';
    const labelHour = countdown.dataset.labelHour || 'h';
    const labelMinute = countdown.dataset.labelMinute || 'm';

    function tick() {

        const now = Date.now();
        const diff = end - now;

        if (diff <= 0) {
            countdown.innerHTML = "0";
            return;
        }

        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

        countdown.innerHTML = `${days}${labelDay} ${hours}${labelHour} ${minutes}${labelMinute}`;
    }

    tick();
    setInterval(tick, 60000); // 1 dk
}

        tabs.forEach(tab => {
            tab.addEventListener("click", function () {

                tabs.forEach(t => t.classList.remove("active"));
                panes.forEach(p => p.classList.add("hidden"));

                this.classList.add("active");
                document.getElementById(this.dataset.tab)?.classList.remove("hidden");

                history.replaceState(null, null, "#" + this.dataset.tab);
            });
        });

    });

})();
</script>
@endpush
