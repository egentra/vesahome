@foreach ($categories as $cat)

@php
$img = $cat->banner_image
        ? asset('storage/'.$cat->banner_image)
        : asset('assets/img/home-v1/pdct-cgry-01.jpg');
@endphp

<div class="relative group">

<a href="{{ $cat->url }}" class="overflow-hidden block rounded-lg">

<img class="duration-300 transform scale-100 group-hover:scale-110 w-full rounded-lg"
     src="{{ $img }}"
     alt="{{ $cat->name_translated }}">

</a>


<div class="mt-4">

<h5 class="font-medium dark:text-white leading-[1.5] text-xl">

<a href="{{ $cat->url }}" class="text-title dark:text-white">

{{ $cat->name_translated }}

</a>

</h5>


@if(!empty($cat->description[app()->getLocale()]))

<p class="text-gray-600 dark:text-gray-300 text-sm mt-2">

{{ Str::limit(strip_tags($cat->description[app()->getLocale()]),100) }}

</p>

@endif

</div>

</div>

@endforeach
