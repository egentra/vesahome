@php
    $comments = $approvedComments ?? collect();
@endphp

<div class="grid gap-6">
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->has('review'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            {{ $errors->first('review') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-5">
        @forelse ($comments as $item)
            <div class="rounded-xl border border-bdr-clr dark:border-bdr-clr-drk p-5">
                <div class="flex items-center justify-between gap-3">
                    <h6 class="font-semibold text-lg">{{ $item->getMaskedUserName() }}</h6>
                    <span class="text-xs text-title/60 dark:text-white/60">{{ $item->created_at?->format('d.m.Y') }}</span>
                </div>

                <div class="mt-3 flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                        <svg width="15" height="14" viewBox="0 0 15 14" xmlns="http://www.w3.org/2000/svg" class="{{ $i <= (int) $item->rating ? 'text-[#EE9818]' : 'text-[#D2D4D8] dark:text-white/20' }} fill-current">
                            <path d="M11.1622 13.6923L7.181 11.201L3.19978 13.6922C3.05515 13.7839 2.86858 13.7769 2.72931 13.6758C2.59043 13.5751 2.52673 13.4001 2.56864 13.2337L3.70764 8.67717L0.150459 5.6612C0.0189569 5.55107 -0.0324041 5.37191 0.0206119 5.2088C0.0736279 5.04526 0.220726 4.93062 0.391668 4.9187L5.03447 4.59449L6.79065 0.23853C6.91968 -0.07951 7.44233 -0.07951 7.57136 0.23853L9.32754 4.59449L13.9703 4.9187C14.1413 4.93062 14.2884 5.04526 14.3414 5.2088C14.3944 5.37191 14.3431 5.55107 14.2115 5.6612L10.6543 8.67723L11.7933 13.2337C11.8353 13.4001 11.7716 13.5752 11.6327 13.6759C11.4905 13.7791 11.3045 13.7814 11.1622 13.6923Z"/>
                        </svg>
                    @endfor
                </div>

                <p class="sm:text-lg mt-3">{{ $item->comment }}</p>
            </div>
        @empty
            <div class="md:col-span-2 rounded-xl border border-dashed border-bdr-clr dark:border-bdr-clr-drk p-6 text-center text-title/70 dark:text-white/70">
                {{ __('auth.no_comments_yet') }}
            </div>
        @endforelse
    </div>

    <div class="rounded-xl border border-bdr-clr dark:border-bdr-clr-drk p-5">
        <h5 class="text-xl font-semibold">{{ __('auth.leave_a_comment') }}</h5>

        @guest
            <p class="mt-3 text-title/70 dark:text-white/70">
                Yorum yazmak için <a class="text-primary underline" href="{{ route('login', ['locale' => app()->getLocale()]) }}">giriş yapın</a>.
            </p>
        @else
            @if(!($canReview ?? false))
                <p class="mt-3 text-title/70 dark:text-white/70">
                    Bu ürünü satın alan kullanıcılar yorum yapabilir.
                </p>
            @else
                <form action="{{ route('product.comments.store', ['locale' => app()->getLocale(), 'product' => $product->id]) }}" method="POST" class="mt-4 grid gap-4">
                    @csrf
                    <div>
                        <label class="block mb-2 text-sm font-medium">{{ __('auth.reviews') }} (1-5)</label>
                        <select name="rating" class="w-full h-12 bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-gray-700 rounded-xl px-4">
                            @for($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}" @selected(old('rating') == $r)>{{ $r }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium">{{ __('auth.comment') }}</label>
                        <textarea name="comment" rows="5" class="w-full bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-gray-700 rounded-xl p-4" placeholder="{{ __('auth.your_message') }}">{{ old('comment') }}</textarea>
                    </div>
                    <div class="text-sm text-title/60 dark:text-white/60">
                        Yorumunuz gönderildikten sonra moderasyon onayı ile yayınlanır.
                    </div>
                    <div>
                        <button type="submit" class="btn btn-solid" data-text="{{ __('auth.post_comment') }}">
                            <span>{{ __('auth.post_comment') }}</span>
                        </button>
                    </div>
                </form>
            @endif
        @endguest
    </div>
</div>