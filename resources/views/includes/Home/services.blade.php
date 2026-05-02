@php
$services = [
    [
        'img' => 'assets/img/svg/car.svg',
        'title' => __('auth.free_shipping'),
        'desc' => __('auth.free_shipping_description'),
        'data' => "100",
    ],
    [
        'img' => 'assets/img/svg/box.svg',
        'title' => __('auth.easy_to_return'),
        'desc' => __('auth.easy_to_return_description'),
        'data' => "200",
    ],
    [
        'img' => 'assets/img/svg/card.svg',
        'title' => __('auth.secure_payment'),
        'desc' => __('auth.secure_payment_description'),
        'data' => "300",
    ],
    [
        'img' => 'assets/img/svg/support.svg',
        'title' => __('auth.customer_support'),
        'desc' => __('auth.customer_support_description'),
        'data' => "400",
    ]
];
@endphp

@foreach ($services as $item)
    <div class="why-choose-card p-6 rounded-[10px]" data-aos="fade-up" data-aos-delay="{{ $item['data'] }}">
        <img src="{{ asset($item['img']) }}" class="w-12 h-12" alt="">
        <h4 class="font-semibold leading-none mt-5 sm:mt-7 text-xl md:text-2xl">{{ $item['title'] }}</h4>
        <p class="mt-[15px]">{{ $item['desc'] }} </p>
    </div>
@endforeach
