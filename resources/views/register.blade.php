@extends('layouts.main')

@section('title', 'Kayıt Ol')

@section('content')

<div class="flex">
    <div class="w-1/2 hidden md:block lg:flex-1">
        <img class="h-full object-cover"
             src="{{ asset('assets/img/bg/register.jpg') }}"
             alt="register">
    </div>

    <div class="w-full md:w-1/2 lg:max-w-lg xl:max-w-3xl lg:w-full py-16 px-[20px] sm:px-8 lg:p-16 xl:p-24 relative z-10 flex items-center overflow-hidden">
        <div class="mx-auto md:mx-0 max-w-md">

            <h2 class="leading-none text-4xl font-bold">
                {{ __('auth.create_new_account') }}
            </h2>

            <p class="text-lg mt-[15px]">
                {{ __('auth.subtitle') }}
            </p>

            {{-- ✅ FORM BAŞLANGIÇ --}}
            <form method="POST" action="{{ route('register.store') }}" class="mt-6">
                @csrf

                {{-- HATA MESAJLARI --}}
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-600 rounded">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- AD SOYAD --}}
                <div class="mt-5">
                    <label class="text-base sm:text-lg font-medium block mb-2">
                        {{ __('auth.full_name') }}
                    </label>
                    <input name="name"
                           value="{{ old('name') }}"
                           type="text"
                           class="w-full h-12 border p-4 outline-none duration-300"
                           placeholder="{{ __('auth.full_name') }}"
                           required>
                </div>

                {{-- EMAIL --}}
                <div class="mt-5">
                    <label class="text-base sm:text-lg font-medium block mb-2">
                        {{ __('auth.email') }}
                    </label>
                    <input name="email"
                           value="{{ old('email') }}"
                           type="email"
                           class="w-full h-12 border p-4 outline-none duration-300"
                           placeholder="{{ __('auth.your_email') }}"
                           required>
                </div>

                {{-- GLOBAL TELEFON --}}
                <div class="mt-5">
                    <label class="text-base sm:text-lg font-medium block mb-2">
                        {{ __('auth.phone') ?? 'Phone Number' }}
                    </label>
                    <input name="phone"
                           value="{{ old('phone') }}"
                           type="tel"
                           class="w-full h-12 border p-4 outline-none duration-300"
                           placeholder="+12025550123"
                           pattern="^\+[1-9]\d{6,14}$"
                           required>
                </div>

                {{-- PASSWORD --}}
                <div class="mt-5">
                    <label class="text-base sm:text-lg font-medium block mb-2">
                        {{ __('auth.password') }}
                    </label>
                    <input name="password"
                           type="password"
                           class="w-full h-12 border p-4 outline-none duration-300"
                           placeholder="********"
                           required>
                </div>

                {{-- PASSWORD CONFIRM --}}
                <div class="mt-5">
                    <label class="text-base sm:text-lg font-medium block mb-2">
                        {{ __('auth.password_confirmation') ?? 'Confirm Password' }}
                    </label>
                    <input name="password_confirmation"
                           type="password"
                           class="w-full h-12 border p-4 outline-none duration-300"
                           placeholder="********"
                           required>
                </div>

                {{-- SUBMIT --}}
                <button type="submit"
                        class="mt-6 w-full h-12 bg-primary text-white font-medium hover:opacity-90 transition">
                    {{ __('auth.register') }}
                </button>

            </form>

            <p class="text-lg mt-[15px]">
                {{ __('auth.yes_account') }}
                <a href="{{ route('login') }}"
                   class="text-primary font-medium ml-1">
                    {{ __('auth.login') }}
                </a>
            </p>

        </div>
    </div>
</div>

@endsection
