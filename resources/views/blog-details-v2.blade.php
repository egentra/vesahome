@extends('layouts.main')

@section('title', $blog->title)

@section('content')

    <!-- Blog Details Start -->
    <div class="mt-14">
        <div class="container-fluid">

            {{-- HEADER --}}
            <div class="max-w-[940px] mx-auto" data-aos="fade-up">
                <div>
                    <ul class="flex items-center gap-[10px] flex-wrap">

                        {{-- DATE --}}
                        <li class="text-[15px] leading-none dark:text-white">
                            {{ $blog->published_at->format('d M, Y') }}
                        </li>

                        {{-- CATEGORY --}}
                        @if($blog->category)
                            <li>
                                <a href="{{ route('blog.category', $blog->category->slug) }}"
                                    class="inline-block text-title font-medium text-[15px] leading-none py-[10px] px-5 rounded-md bg-primary-midum">
                                    {{ $blog->category->name }}
                                </a>
                            </li>
                        @endif
                    </ul>

                    {{-- TITLE --}}
                    <h1 class="text-2xl leading-snug sm:text-3xl md:text-[40px] mt-4 md:mt-6 font-bold">
                        {{ $blog->title }}
                    </h1>

                    {{-- AUTHOR --}}
                    <div class="mt-4 sm:mt-5 flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full overflow-hidden">
                            <img class="w-full h-full object-cover"
                                src="{{ $blog->author->avatar_url ?? asset('assets/img/testimonial/tmnl-02.jpg') }}"
                                alt="author">
                        </div>
                        <p>{{ $blog->author->name ?? 'Admin' }}</p>
                    </div>
                </div>
            </div>

            {{-- MAIN IMAGE --}}
            <div class="max-w-[1720px] mx-auto mt-10" data-aos="fade-up" data-aos-delay="100">

                @php
                    $imagePath = !empty($blog->image)
                        ? asset($blog->image)
                        : asset('assets/img/thumb/blog-details.jpg');
                @endphp

                <img class="{{ !empty($blog->image) ? 'w-full max-w-[800px] mx-auto' : '' }}" src="{{ $imagePath }}"
                    alt="{{ $blog->title }}">
            </div>

            {{-- CONTENT WRAPPER --}}
            <div
                class="max-w-[1140px] mx-auto px-5 sm:px-[50px] md:px-[70px] lg:px-24 bg-white dark:bg-title blog-details-wrapper -mt-3 lg:-mt-12 relative z-10 rounded-xl sm:rounded-[20px] pt-8 md:pt-10">

                <!-- ARTICLE CONTENT -->
                <article
                    class="pb-7 md:pb-12 prose prose-h3:!text-3xl prose-h4:!text-2xl sm:prose-lg dark:prose-p:text-white-light dark:prose-li:text-white-light dark:prose-blockquote:text-white max-w-full prose-blockquote:bg-primary prose-blockquote:bg-opacity-10 prose-blockquote:p-5 sm:prose-blockquote:p-7 md:prose-blockquote:text-2xl prose-blockquote:border-none prose-blockquote:not-italic prose-blockquote:before:content-[url('.{{ asset('assets/img/icon/qute.svg') }}')] prose-blockquote:flex prose-blockquote:gap-[10px] prose-blockquote:items-start prose-blockquote:text-xl prose-blockquote:flex-col sm:prose-blockquote:flex-row prose-li:list-none prose-li:before:relative prose-li:before:content-[url('.{{ asset('assets/img/icon/check.svg') }}')] prose-ol:!pl-0 sm:prose-ol:!pl-0 prose-ul:pl-0 sm:prose-ul:pl-0 prose-li:flex prose-li:items-start prose-li:gap-2">

                    {!! $blog->content !!}

                </article>

                {{-- TAGS & SHARE --}}
                <div class="mt-5 sm:mt-7 lg:mt-10 py-5 sm:py-7 lg:py-10 border-y border-bdr-clr dark:border-bdr-clr-drk"
                    data-aos="fade-up">

                    <div class="flex items-center justify-between flex-wrap gap-6">

                        {{-- TAGS --}}
                        <div class="flex items-center justify-center gap-4">
                            <h6 class="font-normal whitespace-nowrap text-lg">{{ __('auth.tags') }} :</h6>

                            <div class="flex flex-wrap gap-[10px]">

                                @forelse($blog->tags as $tag)
                                    <a class="btn btn-theme-outline btn-xs
                                                                                                                                                                               border-bdr-clr dark:!border-bdr-clr-drk
                                                                                                                                                                               !border-opacity-[15%]
                                                                                                                                                                               !text-base !font-normal"
                                        href="{{ route('blog.tag', $tag->slug) }}" data-text="{{ $tag->name }}">
                                        <span>{{ $tag->name }}</span>
                                    </a>
                                @empty
                                    <span class="text-gray-400">{{ __('auth.no_tags') }}</span>
                                @endforelse

                            </div>
                        </div>

                        {{-- SHARE --}}
                        <div class="flex items-center justify-center gap-6">
                            <h6 class="font-normal text-lg">{{ __('auth.share') }} :</h6>

                            <div class="flex items-center gap-6">
                                <a href="#"
                                    class="text-title duration-300 dark:text-white hover:text-primary dark:hover:text-primary">
                                    @include('icons.facebook')
                                </a>

                                <a href="#"
                                    class="text-title duration-300 dark:text-white hover:text-primary dark:hover:text-primary">
                                    @include('icons.twitter')
                                </a>

                                <a href="#"
                                    class="text-title duration-300 dark:text-white hover:text-primary dark:hover:text-primary">
                                    @include('icons.instagram')
                                </a>
                            </div>
                        </div>

                    </div>
                </div>


                {{-- PREVIOUS & NEXT POSTS --}}
                {{-- PREVIOUS & NEXT POSTS --}}
                <div class="s-py-50 flex justify-between flex-col md:flex-row gap-8 md:gap-6" data-aos="fade-up">

                    {{-- PREV POST --}}
                    <div class="md:max-w-[390px] w-full">
                        <h6 class="tracking-[0.5em] font-semibold mb-5 md:mb-6 text-lg">{{ __('auth.prev_post') }}</h6>

                        @if($prev)
                            <div class="group flex sm:items-center gap-[15px]">

                                @php
                                    $prevImage = $prev->image
                                        ? (Str::startsWith($prev->image, 'http')
                                            ? $prev->image
                                            : asset($prev->image))
                                        : asset('assets/img/blog-details/post-01.jpg');
                                @endphp

                                <a href="{{ route('blog.details', $prev->slug) }}"
                                    class="max-w-[80px] h-auto sm:max-w-[114px] w-full flex-none block">
                                    <img class="w-full h-full object-cover" src="{{ $prevImage }}" alt="{{ $prev->title }}">
                                </a>

                                <div class="flex-1">
                                    <ul class="flex items-center gap-[10px] flex-wrap">
                                        <li class="text-[15px] leading-none dark:text-white">
                                            {{ $prev->published_at->format('d M, Y') }}
                                        </li>

                                        @if($prev->category)
                                            <li>
                                                <a href="{{ route('blog.category', $prev->category->slug) }}"
                                                    class="inline-block text-title font-medium text-[15px] leading-none
                                                                                                                                                                                               py-[10px] px-5 rounded-md group-hover:bg-primary
                                                                                                                                                                                               group-hover:text-white duration-300 bg-[#dbcbbd]">
                                                    {{ $prev->category->name }}
                                                </a>
                                            </li>
                                        @endif
                                    </ul>

                                    <h5 class="mt-3 font-medium dark:text-white leading-[1.5] text-xl">
                                        <a href="{{ route('blog.details', $prev->slug) }}" class="text-underline">
                                            {{ $prev->title }}
                                        </a>
                                    </h5>
                                </div>

                            </div>
                        @endif
                    </div>

                    {{-- NEXT POST --}}
                    <div class="md:max-w-[390px] w-full">
                        <h6 class="tracking-[0.5em] font-semibold mb-5 md:mb-6 text-lg">{{ __('auth.next_post') }}</h6>

                        @if($next)
                            <div class="group flex sm:items-center gap-[15px]">

                                @php
                                    $nextImage = $next->image
                                        ? (Str::startsWith($next->image, 'http')
                                            ? $next->image
                                            : asset($next->image))
                                        : asset('assets/img/blog-details/post-02.jpg');
                                @endphp

                                <a href="{{ route('blog.details', $next->slug) }}"
                                    class="max-w-[80px] h-auto sm:max-w-[114px] w-full flex-none block">
                                    <img class="w-full h-full object-cover" src="{{ $nextImage }}" alt="{{ $next->title }}">
                                </a>

                                <div class="flex-1">
                                    <ul class="flex items-center gap-[10px] flex-wrap">
                                        <li class="text-[15px] leading-none dark:text-white">
                                            {{ $next->published_at->format('d M, Y') }}
                                        </li>

                                        @if($next->category)
                                            <li>
                                                <a href="{{ route('blog.category', $next->category->slug) }}" class="inline-block text-title font-medium text-[15px] leading-none
                                                                        py-[10px] px-5 rounded-md group-hover:bg-primary
                                                                        group-hover:text-white duration-300 bg-[#dbcbbd]">
                                                    {{ $next->category->name }}
                                                </a>
                                            </li>
                                        @endif
                                    </ul>

                                    <h5 class="mt-3 font-medium dark:text-white text-xl">
                                        <a href="{{ route('blog.details', $next->slug) }}" class="text-underline">
                                            {{ $next->title }}
                                        </a>
                                    </h5>
                                </div>

                            </div>
                        @endif
                    </div>

                </div>

                {{-- COMMENTS --}}
                <div class="s-py-50" data-aos="fade-up">
                    <h4 class="font-semibold leading-none mb-5 md:mb-6 text-2xl">{{ __('auth.comment') }} (
                        {{ $comments->count() }} )</h4>

                    <div class="p-5 sm:p-[30px] bg-[#F8F5F0] dark:bg-dark-secondary">

                        @php
                            $parents = $comments->where('parent_id', null);
                        @endphp

                        @forelse($parents as $comment)
                            {{-- ANA YORUM --}}
                            <div class="pb-5 md:pb-[30px] border-b border-bdr-clr dark:border-[#3c434a]">

                                <div
                                    class="flex flex-col sm:flex-row items-start gap-5 pb-4 md:pb-5 border-b border-bdr-clr dark:border-[#3c434a] relative">

                                    {{-- Avatar --}}
                                    <div class="w-[72px] h-[72px] rounded-full flex-none overflow-hidden">
                                        <img class="w-full object-cover" src="{{ asset('assets/img/testimonial/tmnl-01.jpg') }}"
                                            alt="comment">
                                    </div>

                                    {{-- Yorum --}}
                                    <div class="max-w-[532px] w-full">
                                        <h6 class="font-medium leading-none text-lg">
                                            {{ $comment->name }}
                                        </h6>
                                        <p class="mt-2 sm:mt-3">{{ $comment->comment }}</p>
                                    </div>

                                    <a href="#" class="absolute top-0 right-0 text-title leading-none dark:text-white
                                                data-comment=" {{ $comment->id }}">
                                        {{ __('auth.reply') }}
                                    </a>
                                </div>

                                {{-- CEVAPLAR --}}
                                @php
                                    $replies = $comments->where('parent_id', $comment->id);
                                @endphp

                                @foreach($replies as $reply)
                                    <div class="flex flex-col sm:flex-row items-start gap-5 pt-4 md:pt-5 relative ml-5 sm:ml-8">
                                        <div class="w-[40px] h-[40px] rounded-full flex-none overflow-hidden">
                                            <img class="w-full object-cover" src="{{ asset('assets/img/testimonial/tmnl-02.jpg') }}"
                                                alt="reply">
                                        </div>

                                        <div class="max-w-[532px] w-full">
                                            <h6 class="font-medium leading-none text-lg">
                                                {{ $reply->name }}
                                            </h6>
                                            <p class="mt-2 sm:mt-3">{{ $reply->comment }}</p>
                                        </div>

                                        <a href="#" class="absolute top-5 right-0 text-title leading-none dark:text-white"
                                            data-comment="{{ $reply->id }}">
                                            {{ __('auth.reply') }}
                                        </a>

                                    </div>
                                @endforeach

                            </div>

                        @empty
                            <p class="text-gray-500">{{ __('auth.no_comments_yet') }}</p>
                        @endforelse

                    </div>
                </div>

                {{-- COMMENT FORM --}}
                <div class="pt-3 s-pb-50 max-w-[500px] mx-auto" data-aos="fade-up">

                    <h4 class="leading-none text-xl sm:text-2xl mb-5 sm:mb-6 font-bold">
                        {{ __('auth.leave_a_comment') }}
                    </h4>

                    <form
                        action="{{ route('blog.comment.store', ['locale' => app()->getLocale(), 'blogId' => $blog->id]) }}"
                        method="POST">
                        @csrf

                        {{-- Reply için otomatik dolacak --}}
                        <input type="hidden" name="parent_id" id="parent_id" value="">

                        <div class="grid gap-[15px]">

                            <div>
                                <input name="name" type="text" placeholder="{{ __('auth.full_name') }}" required
                                    class="w-full h-12 md:h-14 border border-[#3C474E] p-4 bg-transparent">
                            </div>

                            <div>
                                <input name="email" type="email" placeholder="{{ __('auth.email') }}" required
                                    class="w-full h-12 md:h-14 border border-[#3C474E] p-4 bg-transparent">
                            </div>

                            <div>
                                <textarea name="message" placeholder="{{ __('auth.leave_a_comment') }}" required
                                    class="w-full h-28 md:h-[170px] border border-[#3C474E] p-4 bg-transparent"></textarea>
                            </div>

                        </div>

                        <div class="mt-4 md:mt-6">
                            <button class="btn btn-theme-solid" type="submit" data-text="{{ __('auth.post_comment') }}">
                                <span>{{ __('auth.post_comment') }}</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
    <!-- Blog Details End -->



    <!-- Related Posts -->
    <div class="s-py-100">
        <div class="container-fluid">

            <div class="max-w-xl mx-auto text-center mb-12" data-aos="fade-up">
                <svg class="w-16 mx-auto" ...></svg>
                <h3 class="text-3xl font-medium mt-6">{{ __('auth.related_posts') }}</h3>
                <p class="mt-3">{{ __('auth.related_posts_description') }}</p>
            </div>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-[30px] max-w-[1720px] mx-auto"
                data-aos="fade-up" data-aos-delay="100">

                @include('includes.Home.blog', ['items' => $relatedPosts])


            </div>
        </div>
    </div>

@endsection


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const replyButtons = document.querySelectorAll('.reply-btn');
        const parentInput = document.getElementById('parent_id');

        replyButtons.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const id = this.getAttribute('data-comment');

                parentInput.value = id;

                // Yorum formuna scroll
                document.querySelector('form').scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    });
</script>
