@extends('layouts.main')

@section('title', __('ui.tag_page_title', ['tag' => $tagTitle]))

@section('content')
    <div class="bg-[#F8F5F0] dark:bg-dark-secondary py-5 md:py-[30px]">
        <div class="container-fluid">
            <ul class="flex items-center gap-[10px] text-base md:text-lg leading-none font-normal text-title dark:text-white max-w-[1720px] mx-auto flex-wrap">
                <li><a href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li><a href="{{ route('shop-v1', ['locale' => app()->getLocale()]) }}">{{ __('auth.shop') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ __('ui.tag_label') }}: #{{ $tagTitle }}</li>
            </ul>
        </div>
    </div>

    <div class="s-py-100">
        <div class="container-fluid">
            <div class="max-w-[1720px] mx-auto">
                <h2 class="text-2xl md:text-4xl font-medium text-title dark:text-white">
                    {{ __('ui.tag_products_heading', ['tag' => $tagTitle]) }}
                </h2>
            </div>

            <div class="max-w-[1720px] mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-8 pt-8 md:pt-[50px]">
                @forelse($products as $product)
                    @php
                        $detail = $product->details->first();
                        $image = '';
                        if (is_array($detail?->images ?? null) && !empty($detail->images)) {
                            $firstImage = $detail->images[0] ?? '';
                            $image = is_array($firstImage) ? ($firstImage['url'] ?? reset($firstImage)) : $firstImage;
                        }
                        if (!empty($image) && !str_starts_with($image, 'http://') && !str_starts_with($image, 'https://')) {
                            $image = asset(ltrim($image, '/'));
                        }
                        $image = $image ?: asset('assets/img/gallery/product-detls/product-01.jpg');

                        $price = number_format((float) ($detail?->price ?? 0), 2);
                        $discountPrice = $detail?->discount_price ? number_format((float) $detail->discount_price, 2) : null;
                        $symbol = $detail?->getCurrencySymbol() ?? '₺';
                    @endphp

                    <div class="product-card group relative">
                        <div class="relative overflow-hidden">
                            <img src="{{ $image }}" alt="{{ $product->name_translated }}"
                                class="w-full transition-transform duration-500 group-hover:scale-105">

                            @if($discountPrice)
                                <span class="absolute top-4 left-4 bg-primary text-white text-sm px-3 py-1 rounded">{{ __('auth.sale') }}</span>
                            @endif

                            <a href="{{ route('product.show', [
                                'locale' => app()->getLocale(),
                                'segment' => config('locales.route_segments.product.' . app()->getLocale()),
                                'product' => $product->slug_translated
                            ]) }}"
                                class="absolute inset-0 z-[20] bg-black/40 text-white opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center text-lg font-medium">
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
                                @if($discountPrice)
                                    <span class="text-primary text-xl font-semibold">{{ $discountPrice }} {{ $symbol }}</span>
                                    <span class="line-through text-gray-400 ml-2">{{ $price }} {{ $symbol }}</span>
                                @else
                                    <span class="text-primary text-xl font-semibold">{{ $price }} {{ $symbol }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500 text-lg mt-10">
                        {{ __('ui.tag_no_products', ['tag' => $tagTitle]) }}
                    </p>
                @endforelse
            </div>

            @if ($products->hasPages())
                <div class="mt-16 flex justify-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

