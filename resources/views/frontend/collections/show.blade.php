@extends('layouts.main')

@section('title', $collection->display_name ?? 'Collection')

@section('content')

    @php
        $locale = request()->route('locale') ?? app()->getLocale();
        $brandName = $collection->brand?->display_name ?? $collection->brand?->name_translated ?? null;
        $brandLogo = $collection->brand?->logo_url ?? null;
        $collectionName = $collection->display_name ?? $collection->name_translated ?? 'Collection';
        $collectionDesc = $collection->description_translated ?? null;
    @endphp

    <!-- Banner Start -->
    <div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
        style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
        <div class="text-center w-full">
            <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center">
                {{ $collectionName }}
            </h2>
            <ul
                class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white mt-3 md:mt-4">
                <li><a href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ $collection->display_name }}</li>
            </ul>
        </div>
    </div>
    <!-- Banner End -->

    <div class="s-py-100">
        <div class="container-fluid">
            <div class="max-w-[1720px] mx-auto">
                <!-- Collection Header -->
                <div class="mb-10 md:mb-14">
                    <div class="rounded-2xl bg-white dark:bg-title border border-black/5 dark:border-white/10 shadow-sm p-6 sm:p-8">
                            <div>
                                @if($brandName)
                                    <div class="flex items-center gap-3 mb-4">
                                        @if($brandLogo)
                                            <img src="{{ $brandLogo }}" alt="{{ e($brandName) }}"
                                                 class="h-10 w-10 rounded-xl object-cover bg-white dark:bg-title border border-black/5 dark:border-white/10">
                                        @endif
                                        <div class="text-sm text-title/80 dark:text-white/70">
                                            <div class="font-medium text-title dark:text-white">{{ $brandName }}</div>
                                            <div class="text-title/60 dark:text-white/60">{{ __('ui.brands') }}</div>
                                        </div>
                                    </div>
                                @endif

                                <h1 class="text-3xl sm:text-4xl font-semibold leading-tight text-title dark:text-white">
                                    {{ $collectionName }}
                                </h1>

                                @if($collectionDesc)
                                    <p class="mt-4 text-base sm:text-lg text-title/80 dark:text-white/70">
                                        {{ $collectionDesc }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="rounded-xl border border-black/5 dark:border-white/10 bg-[#F7F7F7] dark:bg-white/5 p-4">
                                    <div class="text-xs uppercase tracking-wider text-title/70 dark:text-white/60">
                                        {{ __('ui.products') }}
                                    </div>
                                    <div class="mt-2 text-2xl font-semibold text-title dark:text-white">
                                        {{ number_format($products->total()) }}
                                    </div>
                                </div>
                                <div class="rounded-xl border border-black/5 dark:border-white/10 bg-[#F7F7F7] dark:bg-white/5 p-4">
                                    <div class="text-xs uppercase tracking-wider text-title/70 dark:text-white/60">
                                        {{ __('ui.status') }}
                                    </div>
                                    <div class="mt-2 text-2xl font-semibold text-title dark:text-white">
                                        {{ $collection->is_active ? __('ui.active') : __('ui.inactive') }}
                                    </div>
                                </div>
                                <div class="rounded-xl border border-black/5 dark:border-white/10 bg-[#F7F7F7] dark:bg-white/5 p-4">
                                    <div class="text-xs uppercase tracking-wider text-title/70 dark:text-white/60">
                                        {{ __('ui.filter') }}
                                    </div>
                                    <div class="mt-2 text-base font-semibold text-title dark:text-white">
                                        {{ $collectionName }}
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center gap-3 flex-wrap">
                                <a href="{{ route('shop-v1', ['locale' => $locale]) }}"
                                   class="btn btn-outline"
                                   data-text="{{ __('ui.products') }}">
                                    <span>{{ __('ui.products') }}</span>
                                </a>
                                @if($brandName && $collection->brand?->slug)
                                    <a href="{{ route('shop-v1', ['locale' => $locale]) }}?brand={{ $collection->brand->slug }}"
                                       class="text-sm font-medium text-title/80 dark:text-white/70 hover:text-title dark:hover:text-white transition">
                                        {{ __('ui.brands') }} →
                                    </a>
                                @endif
                            </div>
                    </div>
                </div

                <!-- Products -->
                <div class="flex items-end justify-between gap-6 flex-wrap mb-6 md:mb-8">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-semibold text-title dark:text-white leading-none">
                            {{ __('ui.products') }}
                        </h2>
                        <p class="mt-2 text-title/80 dark:text-white/60">
                            {{ __('ui.showing') }} {{ number_format($products->count()) }} / {{ number_format($products->total()) }}
                        </p>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 lg:gap-[30px]">
                    @include('includes.Shop.shops-v1', ['products' => $products])
                </div>

                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection

