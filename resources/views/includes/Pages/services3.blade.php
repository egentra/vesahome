@php
$services = [
    [
        'img' => 'assets/img/svg/car.svg',
        'title' => __('ui.free_kargo'),
        'class' => "",
        'style' => "",
        'desc' => __('ui.free_kargo_aciklama'),
    ],
    [
        'img' => 'assets/img/svg/box.svg',
        'title' => __('ui.easy_return'),
        'class' => "xl:max-w-[290px] w-full 2xl:flex items-center justify-between gap-7",
        'style' => "w-[1px] h-[120px] border-l border-dashed border-primary hidden 2xl:block",
        'desc' => __('ui.easy_return_aciklama'),
    ],
    [
        'img' => 'assets/img/svg/card.svg',
        'title' => __('ui.secure_payment'),
        'class' => "xl:max-w-[290px] w-full 2xl:flex items-center justify-between gap-7",
        'style' => "w-[1px] h-[120px] border-l border-dashed border-primary hidden 2xl:block",
        'desc' => __('ui.secure_payment_aciklama'),
    ],
    [
        'img' => 'assets/img/svg/support.svg',
        'title' => __('ui.customer_support'),
        'class' => "xl:max-w-[290px] w-full 2xl:flex items-center justify-between gap-7",
        'style' => "w-[1px] h-[120px] border-l border-dashed border-primary hidden 2xl:block",
        'desc' => __('ui.customer_support_aciklama'),
    ],
    [
        'img' => 'assets/img/svg/award.svg',
        'title' => __('ui.quality_control'),
        'class' => "xl:max-w-[290px] w-full 2xl:flex items-center justify-between gap-7",
        'style' => "w-[1px] h-[120px] border-l border-dashed border-primary hidden 2xl:block",
        'desc' => __('ui.quality_control_aciklama'),
    ],
];
@endphp

@foreach ($services as $item)
    <div class="{{ $item['class'] }}">
        <div class="{{ $item['style'] }}"></div>
        <div class="text-center sm:text-left xl:max-w-[205px] w-full">
            <img src="{{ asset($item['img']) }}" class="w-12 h-12" alt="">
            <h5 class="font-semibold text-xl md:text-2xl mt-3 md:mt-7">{{ $item['title'] }}</h5>
            <p class="md:text-lg mt-2 sm:mt-3">{{ $item['desc'] }} </p>
        </div>
    </div>
@endforeach
