@extends('layouts.main')

@section('title', __('ui.carpet_models'))

@section('content')

<!-- Banner Start -->

<div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
     style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
    <div class="text-center w-full">
        <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center">
            {{ __('ui.carpet_models') }}
        </h2>


    <ul class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none
               font-normal text-white mt-3 md:mt-4">
        <li>
            <a href="{{ url(app()->getLocale()) }}">
                {{ __('ui.home') }}
            </a>
        </li>
        <li>/</li>
        <li class="text-primary">{{ __('ui.carpet_models') }}</li>
    </ul>
</div>


</div>
<!-- Banner End -->

<!-- Featured Start -->

<div class="s-py-100 overflow-hidden">
    <div class="container-fluid">
        <div class="max-w-[1720px] mx-auto mb-5 md:mb-6" data-aos="fade-up">
            <h3 class="font-medium leading-none text-2xl md:text-3xl">
                {{ __('ui.featured_models') }}
            </h3>
        </div>
    </div>


<div data-aos="fade-up" data-aos-delay="100">
    <div class="owl-carousel blog-v1-wrapper max-w-[750px] px-[15px] mx-auto"
         data-carousel-autoplay="true"
         data-carousel-loop="true"
         data-carousel-dots="true"
         data-carousel-animateout="false">

        @foreach($categories->take(8) as $category)

            @php
                $locale = app()->getLocale();
                $segment = config('locales.route_segments.category.' . $locale);
                $slug = $category->slug[$locale] ?? $category->slug['tr'] ?? '';
            @endphp

            @include('frontend.category._model', [
                'category' => $category,
                'url' => route('category.show', [
                    'locale' => $locale,
                    'segment' => $segment,
                    'slug' => $slug
                ])
            ])

        @endforeach

    </div>
</div>


</div>
<!-- Featured End -->

<!-- Latest Categories Start -->

<div class="s-pb-100">
    <div class="container-fluid">
        <div class="max-w-[1720px] mx-auto">


        <h3 class="font-medium leading-none text-2xl md:text-3xl mb-5 md:mb-6" data-aos="fade-up">
            {{ __('ui.all_categories') }}
        </h3>

        <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5
                    gap-5 md:gap-[30px]"
             data-aos="fade-up"
             data-aos-delay="100">

            @foreach($categories as $category)

                @php
                    $locale = app()->getLocale();
                    $segment = config('locales.route_segments.category.' . $locale);
                    $slug = $category->slug[$locale] ?? $category->slug['tr'] ?? '';
                @endphp

                @include('frontend.category._model-list', [
                    'category' => $category,
                    'url' => route('category.show', [
                        'locale' => $locale,
                        'segment' => $segment,
                        'slug' => $slug
                    ])
                ])

            @endforeach

        </div>

    </div>
</div>



</div>
<!-- Latest Categories End -->

@endsection
