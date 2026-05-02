<!-- Banner Start -->
@php
    $locale = app()->getLocale();
    $bannersList = collect($banners ?? []);
    $routeName = optional(request()->route())->getName();
    $path = request()->path(); // root can be "/" or ""

    $autoBannerConfig = collect(config('frontend_banners', []));
    $autoMatched = $autoBannerConfig->first(function ($item) use ($routeName, $path) {
        $match = $item['match'] ?? [];
        $routePattern = $match['route'] ?? null;
        $pathPattern = $match['path'] ?? null;

        $routeOk = $routePattern && $routeName && \Illuminate\Support\Str::is($routePattern, $routeName);
        $pathOk = $pathPattern && \Illuminate\Support\Str::is($pathPattern, $path);

        return $routeOk || $pathOk;
    });

    $fallbackAuto = $autoBannerConfig->firstWhere('match', ['path' => '*']);
    $auto = $autoMatched ?: $fallbackAuto;

    $autoSlide = $auto ? [
        'accent' => $auto['accent'] ?? '#BB976D',
        'title' => __($auto['title_key'] ?? 'banners.default.title'),
        'description' => __($auto['description_key'] ?? 'banners.default.description'),
        'badge' => __($auto['badge_key'] ?? 'banners.default.badge'),
        'cta_text' => __($auto['cta_text_key'] ?? 'banners.default.cta_text'),
        'cta_link' => (function () use ($auto) {
            $cta = $auto['cta'] ?? [];
            $route = $cta['route'] ?? null;
            $url = $cta['url'] ?? '/';
            return ($route && \Illuminate\Support\Facades\Route::has($route)) ? route($route) : url($url);
        })(),
        'secondary_text' => __($auto['secondary_text_key'] ?? 'banners.default.secondary_text'),
        'secondary_link' => (function () use ($auto) {
            $secondary = $auto['secondary'] ?? [];
            $route = $secondary['route'] ?? null;
            $url = $secondary['url'] ?? '/';
            return ($route && \Illuminate\Support\Facades\Route::has($route)) ? route($route) : url($url);
        })(),
        'image' => !empty($auto['image']) ? asset($auto['image']) : null,
    ] : null;

    $slides = $bannersList->isNotEmpty()
        ? $bannersList->map(function ($banner) use ($locale) {
            return [
                'accent' => $banner->theme_color ?? '#BB976D',
                'title' => $banner->title[$locale] ?? $banner->title['tr'] ?? $banner->title['en'] ?? null,
                'description' => $banner->description[$locale] ?? $banner->description['tr'] ?? $banner->description['en'] ?? null,
                'badge' => __('banners.default.badge'),
                'cta_text' => $banner->button_text[$locale] ?? $banner->button_text['tr'] ?? $banner->button_text['en'] ?? null,
                'cta_link' => (function () use ($banner, $locale) {
                    $raw = $banner->button_link[$locale] ?? $banner->button_link['tr'] ?? $banner->button_link['en'] ?? '#';
                    if (is_string($raw) && $raw !== '' && \Illuminate\Support\Facades\Route::has($raw)) {
                        return route($raw);
                    }
                    return $banner->href(is_string($raw) ? $raw : '#');
                })(),
                'secondary_text' => __('banners.default.secondary_text'),
                'secondary_link' => url('/'),
                'image' => !empty($banner->banner_image) ? asset('storage/' . $banner->banner_image) : null,
            ];
        })
        : collect($autoSlide ? [$autoSlide] : []);
@endphp

<!-- Banner Area Start (Index V3 style) -->
<div class="home-v3-banner-slider banner-v3-fix owl-carousel pb-16 lg:pb-20" data-carousel-dots="true" data-carousel-items="1" data-carousel-margin="0">
    @forelse($slides as $slide)
        @php
            $accent = $slide['accent'] ?? '#BB976D';
            $title = $slide['title'] ?? null;
            $description = $slide['description'] ?? null;
            $badge = trim((string) ($slide['badge'] ?? __('banners.default.badge')));
            $ctaText = $slide['cta_text'] ?? null;
            $ctaLink = $slide['cta_link'] ?? '#';
            $imagePath = $slide['image'] ?? asset('assets/img/shortcode/carousel/carousel-04.jpg');
        @endphp

        <!-- Single Banner Slide -->
        <div class="lg:flex items-center gap-8 xl:gap-16 2xl:gap-24">
            <div class="lg:w-[55%] relative before:absolute before:w-1/2 before:h-full before:top-0 before:right-0 slider-gradient-overlay crsl-slider-thumb before:hidden lg:before:block overflow-hidden rounded-[12px]">
                <div class="w-full h-[370px] sm:h-[460px] md:h-[540px] lg:h-[640px] xl:h-[720px] 2xl:h-[780px]">
                    <img class="w-full h-full object-cover" src="{{ $imagePath }}" alt="{{ $title ?: 'banner-slider' }}" loading="lazy">
                </div>
            </div>
            <div class="lg:w-[45%] lg:pr-5">
                <div class="lg:max-w-[617px] w-full mt-8 xl:mt-0 crsl-slider-content px-5 lg:px-0">
                    @if($badge !== '')
                        <h4 class="leading-none font-medium dark:text-white text-2xl">
                            {{ $badge }}
                        </h4>
                    @endif
                    <h2 class="leading-none text-4xl sm:text-5xl xl:text-6xl 2xl:text-7xl font-bold mt-6 dark:text-white">
                        {{ $title ?: __('banners.default.title') }}
                        @php $highlight = trim((string) __('banners.default.highlight')); @endphp
                        @if($highlight !== '')
                            <span style="color: {{ $accent }};">{{ $highlight }}</span>
                        @endif
                    </h2>
                    @if($description)
                        <p class="mt-4 md:mt-5 dark:text-white-light">
                            {{ $description }}
                        </p>
                    @endif
                    <div class="button">
                        <a class="btn btn-outline mt-4 md:mt-6" href="{{ $ctaLink }}" data-text="{{ $ctaText ?: __('banners.default.cta_text') }}">
                            <span>{{ $ctaText ?: __('banners.default.cta_text') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <!-- Single Banner Slide -->
        <div class="lg:flex items-center gap-8 xl:gap-16 2xl:gap-24">
            <div class="lg:w-[55%] relative before:absolute before:w-1/2 before:h-full before:top-0 before:right-0 slider-gradient-overlay crsl-slider-thumb before:hidden lg:before:block overflow-hidden rounded-[12px]">
                <div class="w-full h-[370px] sm:h-[460px] md:h-[540px] lg:h-[640px] xl:h-[720px] 2xl:h-[780px]">
                    <img class="w-full h-full object-cover" src="{{ asset('assets/img/shortcode/carousel/carousel-04.jpg') }}" alt="banner-slider" loading="lazy">
                </div>
            </div>
            <div class="lg:w-[45%] lg:pr-5">
                <div class="lg:max-w-[617px] w-full mt-8 xl:mt-0 crsl-slider-content px-5 lg:px-0">
                    <h4 class="leading-none font-medium dark:text-white text-2xl">
                        {{ __('banners.default.badge') }}
                    </h4>
                    <h2 class="leading-none text-4xl sm:text-5xl xl:text-6xl 2xl:text-7xl font-bold mt-6 dark:text-white">
                        {{ __('banners.default.title') }}
                    </h2>
                    <p class="mt-4 md:mt-5 dark:text-white-light">
                        {{ __('banners.default.description') }}
                    </p>
                    <div class="button">
                        <a class="btn btn-outline mt-4 md:mt-6" href="{{ url('/') }}" data-text="{{ __('banners.default.cta_text') }}">
                            <span>{{ __('banners.default.cta_text') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforelse
</div>
<!-- Banner Area End -->
<!-- Banner End -->
