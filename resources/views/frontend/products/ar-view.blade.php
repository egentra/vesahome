@extends('layouts.main')

@section('title', __('ar.view_at_home'))

@section('content')
    <div class="bg-[#F8F5F0] dark:bg-dark-secondary py-5 md:py-[30px]">
        <div class="container-fluid">
            <ul class="flex items-center gap-[10px] text-base md:text-lg leading-none font-normal text-title dark:text-white max-w-[1720px] mx-auto flex-wrap">
                <li><a href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li><a href="{{ route('product.show', ['locale' => app()->getLocale(), 'segment' => config('locales.route_segments.product.' . app()->getLocale()), 'product' => $product->slug_translated]) }}">{{ $product->name_translated }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ __('ar.view_at_home') }}</li>
            </ul>
        </div>
    </div>

    <div class="s-py-100">
        <div class="container-fluid">
            <div class="max-w-[980px] mx-auto">
                <div class="rounded-2xl border border-[#E3E5E6] dark:border-white/10 bg-white dark:bg-dark-secondary p-5 md:p-8">
                    <h2 class="text-title dark:text-white text-2xl md:text-3xl font-semibold">
                        {{ __('ar.place_product_title') }}
                    </h2>
                    <p class="mt-2 text-gray-600 dark:text-gray-300">
                        {{ __('ar.place_product_desc') }}
                    </p>

                    <div class="mt-6 rounded-xl overflow-hidden border border-[#E3E5E6] dark:border-white/10">
                        <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
                        <model-viewer
                            src="{{ $ar['glb'] }}"
                            ios-src="{{ $ar['usdz'] }}"
                            ar
                            ar-modes="scene-viewer quick-look webxr"
                            camera-controls
                            auto-rotate
                            shadow-intensity="1"
                            ar-scale="{{ $ar['scale'] }}"
                            ar-placement="{{ $ar['placement'] }}"
                            alt="{{ $ar['title'] }}"
                            style="width:100%;height:62vh;background:#f7f7f8;">
                            <button slot="ar-button"
                                    class="absolute left-1/2 -translate-x-1/2 bottom-5 inline-flex items-center justify-center rounded-lg bg-primary text-white px-5 py-3 font-semibold">
                                {{ __('ar.start_ar') }}
                            </button>
                        </model-viewer>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
