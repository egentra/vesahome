@extends('layouts.main')

@section('title', __('auth.titlelogin'))

@section('content')

<div class="flex min-h-screen">

    {{-- SOL GÖRSEL --}}
    <div class="w-1/2 hidden md:block lg:flex-1">
        <img class="h-full object-cover"
             src="{{ asset('assets/img/bg/login.jpg') }}"
             alt="login">
    </div>

    {{-- SAĞ FORM ALANI --}}
    <div class="w-full md:w-1/2 lg:max-w-lg xl:max-w-3xl lg:w-full py-16 px-6 lg:p-16 xl:p-24 flex items-center">
        <div class="max-w-md w-full">

            <h2 class="text-4xl font-bold">
                {{ __('auth.welcome') }}
            </h2>

            <p class="text-lg mt-3 text-gray-500">
                {{ __('auth.subtitle') }}
            </p>

            <form id="loginForm" class="mt-8 space-y-5">
                @csrf

                {{-- ERROR MESSAGE --}}
                <div id="errorBox" class="hidden p-3 bg-red-100 text-red-600 rounded"></div>

                {{-- NORMAL LOGIN ALANI --}}
                <div id="credentialArea" class="space-y-5">

                    <div>
                        <label class="block mb-2 font-medium">
                            {{ __('auth.email') }}
                        </label>
                        <input name="email"
                               type="email"
                               class="w-full h-12 border p-4 focus:border-primary outline-none"
                               placeholder="{{ __('auth.email_placeholder') }}"
                               required>
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">
                            {{ __('auth.password') }}
                        </label>
                        <input name="password"
                               type="password"
                               class="w-full h-12 border p-4 focus:border-primary outline-none"
                               placeholder="{{ __('auth.password_placeholder') }}"
                               required>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="remember" class="h-4 w-4">
                            {{ __('auth.remember') }}
                        </label>

                        <a href="#" class="text-primary hover:underline">
                            {{ __('auth.forgot') }}
                        </a>
                    </div>

                </div>

                {{-- OTP ALANI --}}
                <div id="otpArea" class="hidden space-y-4">

                    <div>
                        <label class="block mb-2 font-medium">
                            {{ __('auth.verification_code') ?? 'Verification Code' }}
                        </label>
                        <input type="text"
                               id="otpCode"
                               class="w-full h-12 border p-4 focus:border-primary outline-none"
                               placeholder="******">
                    </div>

                    <button type="button"
                            id="verifyOtpBtn"
                            class="w-full h-12 bg-primary text-white font-medium hover:opacity-90 transition">
                        {{ __('auth.verify') ?? 'Verify Code' }}
                    </button>

                </div>

                {{-- SUBMIT --}}
                <button type="submit"
                        id="loginBtn"
                        class="w-full h-12 bg-primary text-white font-medium hover:opacity-90 transition">
                    {{ __('auth.submit') }}
                </button>

                <p class="text-lg mt-4">
                    {!! __('auth.no_account', [
                        'register' => '<a href="'. route('register') .'" class="text-primary font-medium">'.__('auth.register').'</a>'
                    ]) !!}
                </p>

            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    console.log("=== LOGIN SCRIPT INITIALIZED ===");

    const form           = document.getElementById('loginForm');
    const credentialArea = document.getElementById('credentialArea');
    const otpArea        = document.getElementById('otpArea');
    const loginBtn       = document.getElementById('loginBtn');
    const verifyBtn      = document.getElementById('verifyOtpBtn');
    const errorBox       = document.getElementById('errorBox');

    const emailInput    = form.querySelector('input[name="email"]');
    const passwordInput = form.querySelector('input[name="password"]');
    const otpInput      = document.getElementById('otpCode');

    let currentEmail = null;

    function showError(message) {
        console.log("SHOW ERROR:", message);
        errorBox.classList.remove('hidden');
        errorBox.innerText = message;
    }

    function hideError() {
        errorBox.classList.add('hidden');
        errorBox.innerText = '';
    }

    async function debugResponse(response, label) {

        console.log(`=== ${label} RESPONSE STATUS ===`, response.status);

        const contentType = response.headers.get('content-type');
        console.log(`${label} Content-Type:`, contentType);

        const rawText = await response.text();
        console.log(`${label} RAW RESPONSE:`, rawText);

        if (!contentType || !contentType.includes('application/json')) {
            throw new Error("Server did not return JSON");
        }

        try {
            return JSON.parse(rawText);
        } catch (e) {
            console.error("JSON PARSE FAILED:", e);
            throw e;
        }
    }

    function switchToOtpMode(email) {
        console.log("Switching to OTP mode for:", email);

        currentEmail = email;

        credentialArea.classList.add('hidden');
        loginBtn.classList.add('hidden');
        otpArea.classList.remove('hidden');

        passwordInput.removeAttribute('required');
        passwordInput.disabled = true;

        emailInput.setAttribute('readonly', true);
    }

    // LOGIN SUBMIT
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        console.log("=== LOGIN SUBMIT ===");
        console.log("Email:", emailInput.value);
        console.log("Password length:", passwordInput.value.length);

        hideError();

        try {

            const response = await fetch("{{ route('login.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            });

            const data = await debugResponse(response, "LOGIN");

            console.log("LOGIN PARSED DATA:", data);

            if (data.status === 'inactive') {
                switchToOtpMode(emailInput.value);
                return;
            }

            if (data.status === 'success') {
                console.log("LOGIN SUCCESS → redirecting");
                window.location.href = data.redirect;
                return;
            }

            showError(data.message);

        } catch (err) {
            console.error("LOGIN ERROR:", err);
            showError('System error occurred.');
        }
    });

    // OTP VERIFY
    verifyBtn.addEventListener('click', async () => {

        console.log("=== OTP VERIFY CLICKED ===");
        console.log("Current Email:", currentEmail);
        console.log("Entered OTP:", otpInput.value);

        hideError();

        try {

            const response = await fetch("{{ route('login.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    email: currentEmail,
                    code: otpInput.value.trim()
                })
            });

            const data = await debugResponse(response, "OTP");

            console.log("OTP PARSED DATA:", data);

            if (data.status === 'success') {
                console.log("OTP SUCCESS → redirecting");
                window.location.href = data.redirect;
                return;
            }

            showError(data.message);

        } catch (err) {
            console.error("OTP ERROR:", err);
            showError('Verification failed.');
        }
    });

});
</script>

@endsection
