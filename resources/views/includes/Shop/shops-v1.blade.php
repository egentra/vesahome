@foreach ($products as $product)
    @php
        // Ürünün ilk detay kaydını al (collection olabilir)
        $detail = $product->details->first();

        // Görsel URL (daima string)
        $imageUrl = is_string(optional($detail)->image_url)
            ? optional($detail)->image_url
            : asset('assets/img/shortcode/product-card/pdct-01.jpg');

        // Fiyatlar
        $price = (float) optional($detail)->getPrice();
        $discountPrice = (float) optional($detail)->getDiscountPrice();

        // Etiketler
        $isNew = $product->is_new ?? false;
        $isOnSale = $product->is_on_sale ?? false;

        // İndirim yüzdesi
        $discountPercent = ($discountPrice > 0 && $price > 0)
            ? round(100 - ($discountPrice / $price * 100))
            : null;
    @endphp

    <div class="group">
        <div class="relative overflow-hidden">
            <a href="{{ url(app()->getLocale() . '/product-details/' . $product->slug_translated) }}">
                <img class="w-full transform group-hover:scale-110 duration-300"
                     src="{{ e($imageUrl) }}"
                     alt="{{ e($product->name_translated ?? 'Product') }}">
            </a>

            {{-- Etiketler --}}
            @if ($isNew)
                <div class="absolute z-10 top-7 left-7 pt-[10px] pb-2 px-3 bg-[#9739E1] rounded-[30px] font-primary text-[14px] text-white font-semibold leading-none">
                    NEW
                </div>
            @elseif ($discountPercent)
                <div class="absolute z-10 top-7 left-7 py-[11px] px-3 bg-[#E13939] rounded-[30px] font-primary text-base text-white font-semibold leading-none">
                    {{ $discountPercent }}% OFF
                </div>
            @elseif ($isOnSale)
                <div class="absolute z-10 top-7 left-7 pt-[10px] pb-2 px-3 bg-[#1CB28E] rounded-[30px] font-primary text-[14px] text-white font-semibold leading-none">
                    Hot Sale
                </div>
            @endif

            {{-- Hover butonları --}}
            <div class="absolute z-10 top-[76%] right-3 transform -translate-y-[40%] opacity-0 duration-300 transition-all group-hover:-translate-y-1/2 group-hover:opacity-100 flex flex-col items-end gap-3">
                <a href="#"
                   class="bg-white dark:bg-title dark:text-white bg-opacity-80 flex items-center justify-center gap-2 px-4 py-[10px] text-base leading-none text-title rounded-[40px] h-14 overflow-hidden new-product-icon">
                    <svg class="dark:text-white fill-current" width="20" height="22" viewBox="0 0 24 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.3927 0.0917969C15.4463 0.0917969 13.7401 0.959692 12.4584 2.60171C12.2875 2.8207 12.1351 3.03979 12.0001 3.25198C11.865 3.03974 11.7127 2.8207 11.5417 2.60171C10.2601 0.959692 8.55381 0.0917969 6.60743 0.0917969C2.93056 0.0917969 0.300781 3.17049 0.300781 6.86477C0.300781 11.089 3.7629 15.0701 11.5265 19.7733C11.672 19.8614 11.8361 19.9055 12.0001 19.9055C12.1641 19.9055 12.3281 19.8615 12.4737 19.7733C20.2372 15.0702 23.6994 11.089 23.6994 6.86482C23.6994 3.17246 21.0717 0.0917969 17.3927 0.0917969ZM19.4564 12.1247C17.8401 13.9281 15.3977 15.827 12.0001 17.9205C8.60248 15.827 6.16002 13.9281 4.54374 12.1247C2.91873 10.3115 2.1288 8.59096 2.1288 6.86482C2.1288 4.20487 3.92637 1.91981 6.60743 1.91981C7.97277 1.91981 9.13694 2.51346 10.0676 3.6843C10.8118 4.62066 11.1254 5.58754 11.1276 5.59444C11.2466 5.97626 11.6001 6.23634 12.0001 6.23634C12.4001 6.23634 12.7536 5.97631 12.8727 5.59444C12.8756 5.58521 13.1797 4.64849 13.8994 3.72644C14.8351 2.52762 16.0105 1.91976 17.3927 1.91976C20.0766 1.91976 21.8713 4.20702 21.8713 6.86477C21.8713 8.59092 21.0814 10.3114 19.4564 12.1247Z"/>
                    </svg>
                    <span class="mt-1">Add to wishlist</span>
                </a>
                <a href="#"
                   class="bg-white dark:bg-title dark:text-white bg-opacity-80 flex items-center justify-center gap-2 px-4 py-[10px] text-base leading-none text-title rounded-[40px] h-14 overflow-hidden new-product-icon">
                    <svg class="dark:text-white fill-current" width="20" height="22" viewBox="0 0 20 22" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.3167 5.28826H15.7291C15.3918 2.42331 12.9491 0.193359 9.99503 0.193359C7.04097 0.193359 4.59831 2.42331 4.26098 5.28826H1.67337C1.20438 5.28826 0.824219 5.66842 0.824219 6.1374V21.0824C0.824219 21.5514 1.20438 21.9316 1.67337 21.9316H18.3167C18.7857 21.9316 19.1658 21.5514 19.1658 21.0824V6.1374C19.1658 5.66842 18.7857 5.28826 18.3167 5.28826ZM9.99503 1.89166C12.0111 1.89166 13.6896 3.36302 14.014 5.28826H5.97605C6.30043 3.36302 7.97898 1.89166 9.99503 1.89166ZM17.4675 20.2333H2.52252V6.98655H4.22082V9.534C4.22082 10.003 4.60098 10.3832 5.06997 10.3832C5.53895 10.3832 5.91912 10.003 5.91912 9.534V6.98655H14.0709V9.534C14.0709 10.003 14.4511 10.3832 14.9201 10.3832C15.3891 10.3832 15.7692 10.003 15.7692 9.534V6.98655H17.4675V20.2333Z"/>
                    </svg>
                    <span class="mt-1">Add to Cart</span>
                </a>
            </div>
        </div>

        {{-- Ürün bilgileri --}}
        <div class="md:px-2 lg:px-4 xl:px-6 lg:pt-6 pt-5 flex gap-4 md:gap-5 flex-col">
            <h4 class="font-medium leading-none dark:text-white text-lg">
                {{ number_format($discountPrice ?: $price, 2) }}₺
                @if($discountPrice > 0)
                    <span class="text-title/50 line-through pl-2 inline-block">
                        {{ number_format($price, 2) }}₺
                    </span>
                @endif
            </h4>

            <div>
                <h5 class="font-normal dark:text-white text-xl leading-[1.5]">
                    <a href="{{ url(app()->getLocale() . '/product-details/' . $product->slug_translated) }}" class="text-underline">
                        {{ e($product->name_translated ?? 'Ürün') }}
                    </a>
                </h5>

                {{-- Yıldızlar ve yorum sayısı --}}
                <ul class="flex items-center gap-2 mt-1">
                    @for ($i = 0; $i < 5; $i++)
                        <li>
                            <svg width="15" height="14" viewBox="0 0 15 14" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.1622 13.6923L7.181 11.201L3.19978 13.6922C3.05515 13.7839 2.86858 13.7769 2.72931 13.6758C2.59043 13.5751 2.52673 13.4001 2.56864 13.2337L3.70764 8.67717L0.150459 5.6612C0.0189569 5.55107 -0.0324041 5.37191 0.0206119 5.2088C0.0736279 5.04526 0.220726 4.93062 0.391668 4.9187L5.03447 4.59449L6.79065 0.23853C6.91968 -0.07951 7.44233 -0.07951 7.57136 0.23853L9.32754 4.59449L13.9703 4.9187C14.1413 4.93062 14.2884 5.04526 14.3414 5.2088C14.3944 5.37191 14.3431 5.55107 14.2115 5.6612L10.6543 8.67723L11.7933 13.2337C11.8353 13.4001 11.7716 13.5752 11.6327 13.6759C11.4905 13.7791 11.3045 13.7814 11.1622 13.6923Z" fill="#EE9818"/>
                            </svg>
                        </li>
                    @endfor
                    <li class="dark:text-gray-100">({{ (int)($product->comments_count ?? 0) }})</li>
                </ul>
            </div>
        </div>
    </div>
@endforeach
