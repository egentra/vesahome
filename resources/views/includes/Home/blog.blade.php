@php
    $list = $items ??   collect([]);
@endphp


@foreach ($list as $item)
    <div class="group">

        {{-- Blog Image --}}
        @php
            // Seed verileri relative geldiği için doğru asset çıktısı
            $image = $item->featured_image
                ? asset($item->featured_image)
                : asset('assets/img/thumb/blog-details.jpg');
        @endphp

        <a href="{{ route('blog.details', $item->slug) }}" class="overflow-hidden block">
            <img class="duration-300 transform scale-100 group-hover:scale-110 w-full"
                 src="{{ $image }}"
                 alt="{{ $item->title }}">
        </a>

        <div class="text-center mt-4 px-3">

            {{-- Date & Category --}}
            <ul class="flex items-center justify-center gap-[10px] flex-wrap">
                <li class="text-[15px] leading-none dark:text-white">
                    {{ $item->published_at?->format('d M, Y') }}
                </li>

                @if ($item->category)
                    <li>
                        <a href="{{ route('blog.category', $item->category->slug) }}"
                           class="inline-block text-title font-medium text-[15px] leading-none py-2 px-[10px] rounded-md bg-primary-midum">
                            {{ $item->category->name }}
                        </a>
                    </li>
                @endif
            </ul>

            {{-- Title --}}
            <h5 class="text-xl mt-3 font-medium dark:text-white leading-[1.5]">
                <a href="{{ route('blog.details', $item->slug) }}" class="text-underline">
                    {{ $item->title }}
                </a>
            </h5>

        </div>
    </div>
@endforeach
