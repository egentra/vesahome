@extends('layouts.main')

@section('title', __('auth.my_account'))

@section('content')
@php
    $symbol = match (strtoupper(optional($recentOrders->first())->currency ?? 'TRY')) {
        'TRY' => '₺',
        'USD' => '$',
        'EUR' => '€',
        default => '₺',
    };
@endphp

<div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
    style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
    <div class="text-center w-full">
        <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center">{{ __('auth.my_account') }}</h2>
        <ul
            class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white mt-3 md:mt-4">
            <li><a href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
            <li>/</li>
            <li class="text-primary">{{ __('auth.my_account') }}</li>
        </ul>
    </div>
</div>

<div class="s-py-100" data-aos="fade-up">
    <div class="container-fluid">
        <div class="max-w-[1720px] mx-auto flex items-start gap-8 md:gap-12 2xl:gap-24 flex-col md:flex-row my-profile-navtab">
            <div class="w-full md:w-[200px] lg:w-[300px] flex-none">
                <ul
                    class="divide-y dark:divide-paragraph text-title dark:text-white text-base sm:text-lg lg:text-xl flex flex-col justify-center leading-none">
                    <li class="active text-primary pb-3 lg:pb-6 pl-6 lg:pl-12">
                        <a class="duration-300 hover:text-primary"
                            href="{{ url(app()->getLocale() . '/my-account') }}">{{ __('auth.my_account') }}</a>
                    </li>
                    <li class="py-3 lg:py-6 pl-6 lg:pl-12">
                        <a class="duration-300 hover:text-primary"
                            href="{{ url(app()->getLocale() . '/edit-account') }}">{{ __('auth.edit_account') }}</a>
                    </li>
                    <li class="py-3 lg:py-6 pl-6 lg:pl-12">
                        <a class="duration-300 hover:text-primary"
                            href="{{ url(app()->getLocale() . '/order-history') }}">{{ __('auth.order_history') }}</a>
                    </li>
                    <li class="py-3 lg:py-6 pl-6 lg:pl-12">
                        <a class="duration-300 hover:text-primary"
                            href="{{ url(app()->getLocale() . '/wishlist') }}">{{ __('ui.wishlist') }}</a>
                    </li>
                    <li class="pt-3 lg:pt-6 pl-6 lg:pl-12">
                        <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}">
                            @csrf
                            <button class="duration-300 hover:text-primary" type="submit">{{ __('auth.logout') }}</button>
                        </form>
                    </li>
                </ul>
            </div>

            <div class="w-full md:w-auto md:flex-1 overflow-auto grid gap-6">
                <div class="w-full bg-[#F8F8F9] dark:bg-dark-secondary rounded-xl p-5 sm:p-8 lg:p-[40px] border border-[#E3E5E6] dark:border-white/10">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                        <div>
                            <h3 class="font-semibold leading-none text-3xl text-title dark:text-white">
                                {{ $user->name ?? 'Musteri' }}
                            </h3>
                            <p class="leading-none mt-4 text-paragraph dark:text-gray-300">{{ $user->email ?? '-' }}</p>
                            <p class="leading-none mt-3 text-paragraph dark:text-gray-300">
                                {{ $user->phone ?: 'Telefon bilgisi bulunmuyor' }}
                            </p>
                        </div>
                        <a href="{{ url(app()->getLocale() . '/edit-account') }}" class="btn btn-solid" data-text="{{ __('auth.edit_account') }}">
                            <span>{{ __('auth.edit_account') }}</span>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="rounded-xl bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-white/10 p-5">
                        <p class="text-sm text-paragraph dark:text-gray-300">Son 5 Siparis</p>
                        <p class="text-2xl font-bold text-title dark:text-white mt-2">{{ $recentOrders->count() }}</p>
                    </div>
                    <div class="rounded-xl bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-white/10 p-5">
                        <p class="text-sm text-paragraph dark:text-gray-300">Bekleyen</p>
                        <p class="text-2xl font-bold text-amber-600 mt-2">{{ $recentOrders->where('status', 'pending')->count() }}</p>
                    </div>
                    <div class="rounded-xl bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-white/10 p-5">
                        <p class="text-sm text-paragraph dark:text-gray-300">Toplam Tutar</p>
                        <p class="text-2xl font-bold text-title dark:text-white mt-2">
                            {{ $symbol }}{{ number_format((float) $recentOrders->sum('grand_total'), 2) }}
                        </p>
                    </div>
                </div>

                <div class="w-full bg-[#F8F8F9] dark:bg-dark-secondary rounded-xl p-5 sm:p-8 lg:p-[40px] border border-[#E3E5E6] dark:border-white/10">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <h4 class="text-xl sm:text-2xl font-semibold text-title dark:text-white">Son Siparisler</h4>
                        <a href="{{ url(app()->getLocale() . '/order-history') }}"
                            class="text-sm font-semibold text-primary hover:underline">
                            Tumunu Gor
                        </a>
                    </div>

                    @if($recentOrders->isEmpty())
                        <div class="rounded-lg border border-dashed border-[#D7D9DB] dark:border-white/10 p-6 text-center">
                            <p class="text-paragraph dark:text-gray-300">Bu hesapta henuz siparis bulunmuyor.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[720px]">
                                <thead>
                                    <tr class="border-b border-[#E3E5E6] dark:border-white/10 text-left">
                                        <th class="py-3 pr-4 text-sm font-semibold text-title dark:text-white">Siparis No</th>
                                        <th class="py-3 pr-4 text-sm font-semibold text-title dark:text-white">Tarih</th>
                                        <th class="py-3 pr-4 text-sm font-semibold text-title dark:text-white">Tutar</th>
                                        <th class="py-3 pr-4 text-sm font-semibold text-title dark:text-white">Durum</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        @php
                                            $orderSymbol = match (strtoupper((string) ($order->currency ?? 'TRY'))) {
                                                'TRY' => '₺',
                                                'USD' => '$',
                                                'EUR' => '€',
                                                default => '₺',
                                            };
                                            $statusClass = match ($order->status) {
                                                'completed' => 'bg-emerald-100 text-emerald-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                                'processing' => 'bg-blue-100 text-blue-700',
                                                default => 'bg-amber-100 text-amber-700',
                                            };
                                        @endphp
                                        <tr class="border-b border-[#EDEEEF] dark:border-white/10">
                                            <td class="py-4 pr-4">
                                                <a href="{{ route('checkout.success', ['locale' => app()->getLocale(), 'order_number' => $order->order_number]) }}"
                                                    class="font-semibold text-primary hover:underline">
                                                    {{ $order->order_number }}
                                                </a>
                                            </td>
                                            <td class="py-4 pr-4 text-sm text-title dark:text-white">
                                                {{ optional($order->created_at)->format('d.m.Y H:i') }}
                                            </td>
                                            <td class="py-4 pr-4 text-sm font-semibold text-title dark:text-white">
                                                {{ $orderSymbol }}{{ number_format((float) $order->grand_total, 2) }}
                                            </td>
                                            <td class="py-4 pr-4">
                                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                                    {{ strtoupper((string) $order->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
