<!-- Product Category Area Start -->
    <div class="s-py-100-50 overflow-hidden">
        <div class="container-fluid">
            <!-- Section Title -->
            <div class="max-w-xl mx-auto mb-8 md:mb-12 text-center" data-aos="fade-up">
                <div>
                    <svg class="mx-auto w-14 sm:w-24" viewBox="0 0 67 65" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12.756 51.3601C12.1769 55.3028 11.7832 59.3357 11.7832 63H17.2854C17.2854 63 18.1191 58.2701 19.528 52.2941"
                            stroke="#BB976D" stroke-width="2.2" stroke-miterlimit="10" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M54.2154 51.3601C54.7945 55.3028 55.1882 59.3357 55.1882 63H49.686C49.686 63 48.8523 58.2701 47.4434 52.2941"
                            stroke="#BB976D" stroke-width="2.2" stroke-miterlimit="10" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M60.6476 46.513C62.8649 40.3526 64.1991 33.2862 64.9036 28.7084C64.9492 28.4106 64.972 28.1129 64.972 27.8202C64.972 25.3672 63.4186 23.1334 61.0378 22.3174C57.8613 21.2277 54.4327 23.0485 53.5369 26.2858C53.0123 28.1813 52.5195 30.405 52.2483 32.7477C51.9176 35.6087 49.2682 37.6221 46.4249 37.1659C43.4448 36.687 39.2028 36.2689 33.4858 36.2689C27.7689 36.2689 23.5268 36.687 20.5467 37.1659C17.7035 37.6221 15.0541 35.6087 14.7234 32.7477C14.4522 30.405 13.9593 28.1813 13.4348 26.2858C12.7151 23.6871 10.3635 22.0006 7.82049 22.0006C7.19584 22.0006 6.55978 22.102 5.93385 22.3174C3.26798 23.2309 1.63983 25.9222 2.06809 28.7084C2.84099 33.7335 4.37412 41.7565 6.99817 48.2894C7.56201 49.6933 8.81259 50.7056 10.3039 50.9603C14.7297 51.7155 24.7014 53.2334 33.4858 53.2334C42.2703 53.2334 52.242 51.7155 56.6678 50.9603C57.5167 50.8159 58.2871 50.4243 58.8978 49.8567"
                            stroke="#BB976D" stroke-width="2.2" stroke-miterlimit="10" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M7.67188 22.0039C7.67314 19.2379 7.75677 16.472 7.92402 13.7047C8.08113 11.1212 9.02128 8.75057 10.5101 6.83352"
                            stroke="#BB976D" stroke-width="2.2" stroke-miterlimit="10" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M13.2656 4.23101C15.094 2.96902 17.2771 2.18979 19.6402 2.07449C28.8719 1.62342 38.1036 1.62342 47.3353 2.07449C53.6351 2.38238 58.6665 7.4113 59.0479 13.7047C59.2152 16.472 59.2988 19.2379 59.3001 22.0039"
                            stroke="#BB976D" stroke-width="2.2" stroke-miterlimit="10" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M14.6133 31.8984C16.3972 30.2599 20.5919 27.5935 29.3709 26.9441C30.6434 26.8501 32.0123 26.7987 33.4841 26.7987C45.1101 26.7987 50.3114 30.0217 52.3549 31.8984"
                            stroke="#BB976D" stroke-width="2.2" stroke-miterlimit="10" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
                <h3 class="leading-none mt-4 md:mt-6 text-2xl md:text-3xl font-bold">{{ __('auth.product_category') }}</h3>
                <p class="mt-3">{{ __('auth.product_category_description') }}</p>
            </div>
            <!-- Products Wrapper -->
            <div class="max-w-[1720px] mx-auto relative group" data-aos="fade-up" data-aos-delay="100">
                <div class="owl-carousel hv1-pdct-ctgry-slider" data-carousel-items="3" data-carousel-xl="3"
                    data-carousel-lg="2" data-carousel-md="2" data-carousel-sm="2" data-carousel-xs="1"
                    data-carousel-margin="10" data-carousel-loop="true" data-carousel-autoplay="true">

                    <!-- includes/Home/product-category.blade.php -->
                    @include('includes.Home.product-category')

                </div>

                <!-- Slider Navigation -->
                <button
                    class="icon hv1pdct_prev w-9 h-9 md:w-14 md:h-14 flex items-center justify-center text-title duration-300 bg-white hover:bg-primary transform p-2 absolute [top:57%]  -translate-y-1/2 left-0 z-[999]"
                    aria-label="Prev Navigation">
                    <svg class="fill-current" width="24" height="14" viewBox="0 0 24 14" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0.180223 7.38726L5.62434 12.8314C5.8199 13.0598 6.16359 13.0864 6.39195 12.8908C6.62031 12.6952 6.64693 12.3515 6.45132 12.1232C6.43307 12.1019 6.41324 12.082 6.39195 12.0638L1.87877 7.54516L23.4322 7.54516C23.7328 7.54516 23.9766 7.30141 23.9766 7.00072C23.9766 6.70003 23.7328 6.45632 23.4322 6.45632L1.87877 6.45632L6.39195 1.94314C6.62031 1.74758 6.64693 1.40389 6.45132 1.17553C6.25571 0.947171 5.91207 0.920551 5.68371 1.11616C5.66242 1.13441 5.64254 1.15424 5.62434 1.17553L0.180175 6.6197C-0.0308748 6.83196 -0.0308748 7.1749 0.180223 7.38726Z" />
                    </svg>
                </button>
                <button
                    class="icon hv1pdct_next w-9 h-9 md:w-14 md:h-14 flex items-center justify-center text-title duration-300 bg-white hover:bg-primary transform p-2 absolute [top:57%] -translate-y-1/2 right-0 z-[999]"
                    aria-label="Next Navigation">
                    <svg class="fill-current" width="24" height="14" viewBox="0 0 24 14" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M23.8198 6.61958L18.3757 1.17541C18.1801 0.947054 17.8364 0.920433 17.608 1.11604C17.3797 1.31161 17.3531 1.65529 17.5487 1.88366C17.5669 1.90494 17.5868 1.92483 17.608 1.94303L22.1212 6.46168L0.567835 6.46168C0.267191 6.46168 0.0234375 6.70543 0.0234375 7.00612C0.0234375 7.30681 0.267191 7.55052 0.567835 7.55052L22.1212 7.55052L17.608 12.0637C17.3797 12.2593 17.3531 12.6029 17.5487 12.8313C17.7443 13.0597 18.0879 13.0863 18.3163 12.8907C18.3376 12.8724 18.3575 12.8526 18.3757 12.8313L23.8198 7.38714C24.0309 7.17488 24.0309 6.83194 23.8198 6.61958Z" />
                    </svg>
                </button>

            </div>
        </div>
    </div>
    <!-- Product Category Area End -->
