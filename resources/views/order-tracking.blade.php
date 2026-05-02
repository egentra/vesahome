@extends('layouts.main')

@section('title', 'Order Tracking')

@section('content')
    @php
        $isVerificationStep = is_array($pendingVerification ?? null);
    @endphp

    <style>
        .order-tracking-page .ot-muted {
            color: #4b5563 !important;
        }

        .dark .order-tracking-page .ot-muted {
            color: #e5e7eb !important;
        }

        .order-tracking-page .ot-input::placeholder {
            color: #9ca3af !important;
        }

        .dark .order-tracking-page .ot-input::placeholder {
            color: #9ca3af !important;
        }
    </style>

    <div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
        style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
        <div class="text-center w-full">
            <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center">Order Tracking</h2>
            <ul
                class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white mt-3 md:mt-4">
                <li><a href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ __('order.order_tracking') }}</li>
            </ul>
        </div>
    </div>

    <section class="s-py-100 order-tracking-page">
        <div class="container-fluid">
            <div class="max-w-[860px] mx-auto grid grid-cols-1 lg:grid-cols-5 gap-6">
                <div class="lg:col-span-2 bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-white/10 rounded-2xl p-6">
                    <h3 class="text-title dark:text-white text-xl font-semibold">{{ __('order.secure_flow') }}</h3>
                    <ul class="mt-5 space-y-4">
                        <li class="flex items-start gap-3">
                            <span class="mt-1 w-6 h-6 rounded-full bg-primary/10 text-primary text-xs font-semibold flex items-center justify-center">1</span>
                            <p class="ot-muted">{{ __('order.enter_order_number') }}</p>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 w-6 h-6 rounded-full bg-primary/10 text-primary text-xs font-semibold flex items-center justify-center">2</span>
                            <p class="ot-muted">{{ __('order.verification_code') }}</p>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 w-6 h-6 rounded-full bg-primary/10 text-primary text-xs font-semibold flex items-center justify-center">3</span>
                            <p class="ot-muted">{{ __('order.redirect_to_details') }}</p>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-3 bg-white dark:bg-dark-secondary border border-[#E3E5E6] dark:border-white/10 rounded-2xl p-6 md:p-8">
                    <h3 class="text-title dark:text-white text-2xl md:text-3xl font-semibold">
                        {{ $isVerificationStep ? __('order.verify_code') : __('order.find_your_order') }}
                    </h3>

                    @if(session('success'))
                        <div class="mt-5 rounded-lg border border-green-200 bg-green-50 text-green-700 px-4 py-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mt-5 rounded-lg border border-red-200 bg-red-50 text-red-700 px-4 py-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(!$isVerificationStep)
                        <p class="ot-muted mt-3">
                            {{ __('order.privacy_notice') }}

                        </p>

                        <form action="{{ route('order.tracking.search', ['locale' => app()->getLocale()]) }}" method="POST" class="mt-6">
                            @csrf
                            <label for="order_number" class="text-sm text-title dark:text-white font-medium block mb-2">
                                {{ __('order.order_number') }}
                            </label>
                            <input id="order_number" name="order_number" type="text" value="{{ old('order_number') }}"
                                placeholder="{{ __('order.example') }}: VS-AB12CD34EF"
                                class="ot-input w-full h-12 rounded-lg border border-[#D9DDE0] dark:border-white/10 bg-white dark:bg-title px-4 text-title dark:text-white focus:outline-none focus:border-primary">
                            @error('order_number')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror

                            <button type="submit" class="btn btn-solid mt-5 w-full" data-text="{{ __('order.send_verification_code') }}">
                                <span>{{ __('order.send_verification_code') }}</span>
                            </button>
                        </form>
                    @else
                        <p class="ot-muted mt-3">
                            {{ __('order.verification_code') }}
                            <span class="font-semibold text-title dark:text-white">{{ $pendingVerification['email_masked'] ?? 'your email' }}</span>.
                        </p>

                        <form action="{{ route('order.tracking.verify', ['locale' => app()->getLocale()]) }}" method="POST" class="mt-6">
                            @csrf
                            <label for="verification_code" class="text-sm text-title dark:text-white font-medium block mb-2">
                                {{ __('order.verification_code') }}
                            </label>
                            <input id="verification_code" name="verification_code" type="text" maxlength="6" value="{{ old('verification_code') }}"
                                inputmode="numeric" placeholder="000000"
                                class="ot-input w-full h-12 rounded-lg border border-[#D9DDE0] dark:border-white/10 bg-white dark:bg-title px-4 tracking-[0.3em] text-title dark:text-white focus:outline-none focus:border-primary">
                            @error('verification_code')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror

                            <button type="submit" class="btn btn-solid mt-5 w-full" data-text="{{ __('order.verify_code') }}">
                                <span>{{ __('order.verify_code') }}</span>
                            </button>
                        </form>

                        <a href="{{ route('order.tracking', ['locale' => app()->getLocale(), 'reset' => 1]) }}"
                            class="inline-flex mt-4 text-sm text-primary hover:underline">
                            {{ __('order.start_over') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
