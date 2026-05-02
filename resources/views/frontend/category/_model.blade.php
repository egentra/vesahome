@php
$featured = $categories->take(4);
@endphp

@foreach ($featured as $cat)

@php

$img = $cat->banner_image
    ? asset('storage/'.$cat->banner_image)
    : asset('assets/img/home-v1/pdct-cgry-01.jpg');

$title = $cat->name_translated;

$tag = $cat->type_translated;

$date = $cat->created_at
    ? $cat->created_at->locale(app()->getLocale())->translatedFormat('d F, Y')
    : '';

$url = $cat->url;

@endphp


<div class="relative group">

<a href="{{ $url }}" class="overflow-hidden block">

<img class="duration-300 transform scale-100 group-hover:scale-110 w-full"
     src="{{ $img }}"
     alt="{{ $title }}">

</a>


<div class="sm:bg-white sm:bg-opacity-90 sm:dark:bg-title sm:dark:bg-opacity-90
            mt-4 sm:p-5 md:p-6 sm:absolute z-10 bottom-0 left-0 sm:w-11/12 max-w-md">

<ul class="flex items-center gap-[10px] flex-wrap">

<li class="text-[15px] leading-none dark:text-white opacity-80">
{{ $date }}
</li>

<li>

<a href="{{ $url }}"
   class="inline-block text-title font-medium text-[15px] leading-none
          py-[10px] px-5 rounded-md bg-[#dbcbbd]">

{{ $tag }}

</a>

</li>

</ul>


<h5 class="mt-3 font-medium dark:text-white leading-[1.5] text-xl">

<a href="{{ $url }}" class="text-underline">

{{ $title }}

</a>

</h5>

</div>

</div>

@endforeach
