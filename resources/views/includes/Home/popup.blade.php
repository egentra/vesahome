<!-- Quick View Popup Start -->
<div id="quickViewPopup"
     class="quick-view-popup hidden fixed inset-0 z-[99999] bg-black/40 backdrop-blur-sm flex items-center justify-center p-5">
    <div class="bg-white dark:bg-title rounded-2xl shadow-xl relative max-w-[1024px] w-full overflow-hidden">
        <button id="closeQuickView"
                class="absolute top-4 right-4 w-10 h-10 rounded-full bg-gray-200 hover:bg-primary hover:text-white flex items-center justify-center">
            ✕
        </button>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 p-5 md:p-8">
            <div>
                <div id="quickViewImages" class="flex overflow-x-auto gap-3"></div>
            </div>

            <div>
                <h2 id="quickViewName" class="text-2xl font-semibold mb-3"></h2>
                <p id="quickViewCategory" class="text-sm text-gray-500 mb-2"></p>
                <div class="flex items-center gap-3 mb-3">
                    <span id="quickViewPrice" class="text-2xl text-primary font-semibold"></span>
                    <span id="quickViewOldPrice" class="text-gray-400 line-through"></span>
                </div>
                <p id="quickViewDescription" class="text-gray-700 dark:text-white/80 mb-5"></p>

                <a href="#" class="btn btn-solid">{{ __('auth.add_to_cart') }}</a>
            </div>
        </div>
    </div>
</div>
<!-- Quick View Popup End -->
