<li class="relative parent-parent-menu-item">
    <a href="#" class="home-link">{{ __('ui.brands') }}</a>

    <ul
        class="sub-menu lg:absolute z-50 lg:top-full lg:left-0 lg:min-w-[220px]
               lg:invisible lg:transition-all lg:bg-white lg:dark:bg-title
               lg:py-[15px] lg:pr-[30px]">

        @foreach($brands as $brand)
            @php
                $brandUrl = url(app()->getLocale().'/products?brand='.$brand->slug);
            @endphp

            <li>
                <a href="{{ $brandUrl }}" class="sub-menu-item">
                    {{ $brand->name_translated }}
                </a>
            </li>
        @endforeach

        @if($brands->isEmpty())
            <li>
                <span class="sub-menu-item opacity-60">
                    {{ __('ui.no_brands_available') }}
                </span>
            </li>
        @endif

    </ul>
</li>
