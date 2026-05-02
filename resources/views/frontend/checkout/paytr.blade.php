@extends('layouts.main')

@section('title', __('ui.checkout'))

@section('content')
    <style>
        :root {
            --paytr-shell-bg: linear-gradient(180deg, #f7f8fa 0%, #ffffff 100%);
            --paytr-panel-bg: #ffffff;
            --paytr-summary-bg: #f8fafc;
            --paytr-border: rgba(23, 36, 48, .14);
            --paytr-muted: #5f6d7a;
            --paytr-input-bg: #ffffff;
            --paytr-input-border: #d9e1e9;
        }
        .dark {
            --paytr-shell-bg: linear-gradient(180deg, #101725 0%, #0b111d 100%);
            --paytr-panel-bg: #121a28;
            --paytr-summary-bg: #0f1724;
            --paytr-border: rgba(255, 255, 255, .12);
            --paytr-muted: #aeb8c4;
            --paytr-input-bg: #121d2c;
            --paytr-input-border: rgba(255, 255, 255, .16);
        }
        .paytr-shell {
            background: var(--paytr-shell-bg);
        }
        .paytr-card-wrap {
            perspective: 1400px;
        }
        .paytr-panel {
            background: var(--paytr-panel-bg);
            border: 1px solid var(--paytr-border);
        }
        .paytr-summary {
            background: var(--paytr-summary-bg);
            border: 1px solid var(--paytr-border);
        }
        .paytr-muted {
            color: var(--paytr-muted) !important;
        }
        .paytr-card {
            position: relative;
            width: 100%;
            min-height: 220px;
            border-radius: 18px;
            transform-style: preserve-3d;
            transition: transform .65s cubic-bezier(.2, .7, .2, 1);
            box-shadow: 0 20px 50px rgba(10, 30, 70, .18);
        }
        .paytr-card.is-flipped {
            transform: rotateY(180deg);
        }
        .paytr-card-face {
            position: absolute;
            inset: 0;
            border-radius: 18px;
            backface-visibility: hidden;
            overflow: hidden;
        }
        .paytr-card-front {
            background: radial-gradient(circle at 15% 20%, #3f79ff 0%, #1f4ed8 35%, #0f275f 100%);
            color: #fff;
        }
        .dark .paytr-card-front {
            background: radial-gradient(circle at 15% 20%, #355dcc 0%, #1e3f9a 35%, #111e3f 100%);
        }
        .paytr-card-back {
            transform: rotateY(180deg);
            background: linear-gradient(160deg, #102038 0%, #0b1a2f 100%);
            color: #fff;
        }
        .dark .paytr-card-back {
            background: linear-gradient(160deg, #0b162a 0%, #070f1d 100%);
        }
        .paytr-chip {
            width: 42px;
            height: 30px;
            border-radius: 8px;
            background: linear-gradient(135deg, #ffd37a, #f4b43b);
            box-shadow: inset 0 0 0 1px rgba(0, 0, 0, .12);
        }
        .paytr-contactless {
            width: 22px;
            height: 22px;
            position: relative;
            opacity: .92;
        }
        .paytr-contactless::before,
        .paytr-contactless::after {
            content: '';
            position: absolute;
            border: 2px solid rgba(255, 255, 255, .88);
            border-left: 0;
            border-radius: 0 16px 16px 0;
        }
        .paytr-contactless::before {
            width: 10px;
            height: 10px;
            right: 8px;
            top: 5px;
        }
        .paytr-contactless::after {
            width: 16px;
            height: 16px;
            right: 2px;
            top: 2px;
        }
        .paytr-brand {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            opacity: .92;
        }
        .paytr-card-glow {
            position: absolute;
            top: -38%;
            right: -10%;
            width: 60%;
            height: 180%;
            border-radius: 50%;
            background: rgba(255, 255, 255, .18);
            filter: blur(10px);
        }
        .paytr-track {
            height: 44px;
            background: rgba(0, 0, 0, .5);
            margin-top: 22px;
        }
        .paytr-cvv-box {
            margin-top: 22px;
            margin-left: auto;
            margin-right: 22px;
            width: 86%;
            background: #f4f7ff;
            color: #102038;
            border-radius: 8px;
            padding: 8px 12px;
            text-align: right;
            letter-spacing: 0.2em;
            font-weight: 700;
        }
        .paytr-input {
            border-radius: 10px;
            background: var(--paytr-input-bg) !important;
            border-color: var(--paytr-input-border) !important;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .paytr-input:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, .12);
            outline: none;
        }
        .paytr-card-front::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                120deg,
                transparent 20%,
                rgba(255, 255, 255, .2) 38%,
                transparent 52%
            );
            transform: translateX(-140%);
            animation: paytr-shine 6.5s ease-in-out infinite;
            pointer-events: none;
        }
        @keyframes paytr-shine {
            0%, 48% { transform: translateX(-140%); }
            58%, 100% { transform: translateX(140%); }
        }
    </style>

    <div class="flex items-center gap-4 flex-wrap bg-overlay p-14 sm:p-16 before:bg-title before:bg-opacity-70"
        style="background-image:url('{{ asset('assets/img/shortcode/breadcumb.jpg') }}');">
        <div class="text-center w-full">
            <h2 class="text-white text-8 md:text-[40px] font-normal leading-none text-center">
                {{ __('ui.checkout') }}
            </h2>
            <ul
                class="flex items-center justify-center gap-[10px] text-base md:text-lg leading-none font-normal text-white mt-3 md:mt-4 flex-wrap">
                <li><a href="{{ url(app()->getLocale() . '/') }}">{{ __('ui.home') }}</a></li>
                <li>/</li>
                <li class="text-primary">{{ __('ui.checkout') }}</li>
            </ul>
        </div>
    </div>

    <div class="s-py-100 paytr-shell">
        <div class="container-fluid">
            <div class="max-w-[1100px] mx-auto">
                <div class="grid lg:grid-cols-[1.2fr_.8fr] gap-6">
                    <div class="paytr-panel rounded-xl p-6 md:p-10">
                        <div class="flex items-center justify-between gap-4 flex-wrap mb-6">
                            <h3 class="text-title dark:text-white text-2xl font-semibold">
                                {{ __('paytr.secure_payment') }}
                            </h3>
                            <span class="text-sm paytr-muted">
                                {{ $order->order_number }}
                            </span>
                        </div>

                        <form id="paytr-direct-form" method="POST" action="{{ $paytr['endpoint'] ?? 'https://www.paytr.com/odeme' }}" autocomplete="off">
                            @foreach(($paytr['fields'] ?? []) as $fieldName => $fieldValue)
                                <input type="hidden" name="{{ $fieldName }}" value="{{ $fieldValue }}">
                            @endforeach

                            <div class="grid gap-4">
                                <div>
                                    <label class="text-base md:text-lg text-title dark:text-white mb-2 block">{{ __('paytr.card_owner') }}</label>
                                    <input
                                        id="cc_owner"
                                        name="cc_owner"
                                        type="text"
                                        maxlength="50"
                                        required
                                        class="paytr-input w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                        placeholder="{{ __('paytr.card_owner_placeholder') }}">
                                </div>

                                <div>
                                    <label class="text-base md:text-lg text-title dark:text-white mb-2 block">{{ __('paytr.card_number') }}</label>
                                    <input
                                        id="card_number"
                                        name="card_number"
                                        type="text"
                                        inputmode="numeric"
                                        maxlength="19"
                                        required
                                        class="paytr-input w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                        placeholder="{{ __('paytr.card_number_placeholder') }}">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-base md:text-lg text-title dark:text-white mb-2 block">{{ __('paytr.expiry_month') }}</label>
                                        <input
                                            id="expiry_month"
                                            name="expiry_month"
                                            type="text"
                                            inputmode="numeric"
                                            maxlength="2"
                                            required
                                            class="paytr-input w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4 text-title dark:text-white"
                                            placeholder="{{ __('paytr.expiry_month_placeholder') }}">
                                    </div>
                                    <div>
                                        <label class="text-base md:text-lg text-title dark:text-white mb-2 block">{{ __('paytr.expiry_year') }}</label>
                                        <input
                                            id="expiry_year"
                                            name="expiry_year"
                                            type="text"
                                            inputmode="numeric"
                                            maxlength="2"
                                            required
                                            class="paytr-input w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4 text-title dark:text-white"
                                            placeholder="{{ __('paytr.expiry_year_placeholder') }}">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-base md:text-lg text-title dark:text-white mb-2 block">{{ __('paytr.cvv') }}</label>
                                    <input
                                        id="cvv"
                                        name="cvv"
                                        type="password"
                                        inputmode="numeric"
                                        maxlength="4"
                                        required
                                        class="paytr-input w-full h-12 md:h-14 bg-white dark:bg-dark-secondary border border-[#E3E5E6] p-4"
                                        placeholder="{{ __('paytr.cvv_placeholder') }}">
                                </div>
                            </div>

                            <div class="mt-6">
                                <button type="submit" class="btn btn-theme-solid w-full" data-text="{{ __('paytr.pay_now') }}">
                                    <span>{{ __('paytr.pay_now') }}</span>
                                </button>
                            </div>

                            <div id="paytr-bin-status" class="mt-4 text-sm paytr-muted hidden"></div>
                        </form>
                    </div>

                    <div class="space-y-6">
                        <div class="paytr-card-wrap">
                            <div id="paytr-card" class="paytr-card">
                                <div class="paytr-card-face paytr-card-front p-6">
                                    <span class="paytr-card-glow"></span>
                                    <div class="relative z-[1] h-full flex flex-col">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="paytr-chip"></div>
                                                <div class="paytr-contactless" aria-hidden="true"></div>
                                            </div>
                                            <span id="card-preview-brand" class="paytr-brand">{{ __('paytr.card_brand_default') }}</span>
                                        </div>
                                        <div id="card-preview-number" class="mt-8 text-xl md:text-2xl tracking-[0.18em] font-semibold">
                                            •••• ••** **** ****
                                        </div>
                                        <div class="mt-auto flex items-end justify-between">
                                            <div>
                                                <p class="text-[11px] uppercase opacity-70">{{ __('paytr.card_holder_preview') }}</p>
                                                <p id="card-preview-owner" class="text-sm md:text-base font-medium tracking-wide">{{ __('paytr.card_owner_preview_placeholder') }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-[11px] uppercase opacity-70">{{ __('paytr.expires_preview') }}</p>
                                                <p id="card-preview-expiry" class="text-sm md:text-base font-medium tracking-wide">MM/YY</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="paytr-card-face paytr-card-back">
                                    <div class="paytr-track"></div>
                                    <div class="paytr-cvv-box">
                                        <span id="card-preview-cvv">•••</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="paytr-summary rounded-xl p-6">
                        <h4 class="text-title dark:text-white text-xl font-semibold mb-4">{{ __('paytr.payment_summary') }}</h4>
                        <div class="space-y-3 text-sm md:text-base">
                            <div class="flex items-center justify-between">
                                <span class="paytr-muted">{{ __('paytr.order_number') }}</span>
                                <span class="font-semibold text-title dark:text-white">{{ $order->order_number }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="paytr-muted">{{ __('paytr.amount') }}</span>
                                <span class="font-semibold text-title dark:text-white">
                                    {{ number_format((float) $order->grand_total, 2) }} {{ strtoupper((string) $order->currency) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="paytr-muted">{{ __('paytr.email') }}</span>
                                <span class="font-semibold text-title dark:text-white">{{ $order->billing_email }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="paytr-muted">{{ __('paytr.card_schema') }}</span>
                                <span id="paytr-schema" class="font-semibold text-title dark:text-white">-</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="paytr-muted">{{ __('paytr.bank') }}</span>
                                <span id="paytr-bank" class="font-semibold text-title dark:text-white">-</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="paytr-muted">{{ __('paytr.card_program') }}</span>
                                <span id="paytr-brand" class="font-semibold text-title dark:text-white">-</span>
                            </div>
                        </div>

                        <div class="mt-6 p-4 rounded-lg border border-[#E3E5E6] dark:border-white/10 bg-white/50 dark:bg-white/[0.02]">
                            <p class="text-sm paytr-muted">
                                {{ __('paytr.secure_note') }}
                            </p>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const paytrForm = document.getElementById('paytr-direct-form');
            const card3d = document.getElementById('paytr-card');
            const ownerInput = document.getElementById('cc_owner');
            const cardInput = document.getElementById('card_number');
            const monthInput = document.getElementById('expiry_month');
            const yearInput = document.getElementById('expiry_year');
            const cvvInput = document.getElementById('cvv');
            const previewNumber = document.getElementById('card-preview-number');
            const previewOwner = document.getElementById('card-preview-owner');
            const previewExpiry = document.getElementById('card-preview-expiry');
            const previewCvv = document.getElementById('card-preview-cvv');
            const previewBrand = document.getElementById('card-preview-brand');
            const paytrBankEl = document.getElementById('paytr-bank');
            const paytrSchemaEl = document.getElementById('paytr-schema');
            const paytrBrandEl = document.getElementById('paytr-brand');
            const paytrBinStatusEl = document.getElementById('paytr-bin-status');
            const hiddenCardType = paytrForm?.querySelector('input[name="card_type"]');
            const hiddenInstallment = paytrForm?.querySelector('input[name="installment_count"]');
            let binLookupTimer = null;
            let lastBin = '';
            const CARD_OWNER_PLACEHOLDER = @json(__('paytr.card_owner_preview_placeholder'));
            const CARD_MONTH_PLACEHOLDER = @json(__('paytr.expiry_month_placeholder'));
            const CARD_YEAR_PLACEHOLDER = @json(__('paytr.expiry_year_placeholder'));
            const CARD_EXPIRES_PLACEHOLDER = `${CARD_MONTH_PLACEHOLDER}/${CARD_YEAR_PLACEHOLDER}`;
            const CARD_BRAND_DEFAULT = @json(__('paytr.card_brand_default'));

            if (cardInput) {
                cardInput.addEventListener('input', function () {
                    const digits = this.value.replace(/\D/g, '').slice(0, 16);
                    this.value = digits.replace(/(.{4})/g, '$1 ').trim();
                    if (previewNumber) {
                        previewNumber.textContent = formatMaskedCard(digits);
                    }
                    if (previewBrand) {
                        previewBrand.textContent = detectCardBrand(digits);
                    }
                    scheduleBinLookup(digits);
                });
            }

            [cvvInput].forEach(function (el) {
                if (!el) return;
                el.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '');
                });
            });

            ownerInput?.addEventListener('input', function () {
                if (previewOwner) {
                    const value = this.value.trim().toUpperCase();
                    previewOwner.textContent = value !== '' ? value.slice(0, 26) : CARD_OWNER_PLACEHOLDER;
                }
            });

            function updateExpiryPreview() {
                if (!previewExpiry) return;
                const mm = (monthInput?.value || '').replace(/\D/g, '').slice(0, 2);
                const yy = (yearInput?.value || '').replace(/\D/g, '').slice(0, 2);
                previewExpiry.textContent = (mm !== '' || yy !== '') ? `${mm || CARD_MONTH_PLACEHOLDER}/${yy || CARD_YEAR_PLACEHOLDER}` : CARD_EXPIRES_PLACEHOLDER;
            }

            monthInput?.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 2);
                updateExpiryPreview();
            });
            yearInput?.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 2);
                updateExpiryPreview();
            });

            function formatMaskedCard(digits) {
                const firstSix = (digits.slice(0, 6) + '••••••').slice(0, 6);
                const restMasked = '**********';
                const merged = (firstSix + restMasked).slice(0, 16);
                return merged.replace(/(.{4})/g, '$1 ').trim();
            }

            function detectCardBrand(digits) {
                if (/^4/.test(digits)) return 'VISA';
                if (/^(5[1-5]|2[2-7])/.test(digits)) return 'MASTERCARD';
                if (/^3[47]/.test(digits)) return 'AMEX';
                return CARD_BRAND_DEFAULT;
            }

            function setBinStatus(message, isError = false) {
                if (!paytrBinStatusEl) return;
                if (!message) {
                    paytrBinStatusEl.classList.add('hidden');
                    paytrBinStatusEl.textContent = '';
                    paytrBinStatusEl.classList.remove('text-red-500');
                    return;
                }
                paytrBinStatusEl.classList.remove('hidden');
                paytrBinStatusEl.textContent = message;
                paytrBinStatusEl.classList.toggle('text-red-500', isError);
            }

            function resetBinInfo() {
                if (paytrBankEl) paytrBankEl.textContent = '-';
                if (paytrSchemaEl) paytrSchemaEl.textContent = '-';
                if (paytrBrandEl) paytrBrandEl.textContent = '-';
                if (hiddenCardType) hiddenCardType.value = '';
                if (hiddenInstallment) hiddenInstallment.value = '0';
                setBinStatus('');
            }

            async function fetchBinDetail(binDigits) {
                try {
                    const response = await fetch("{{ route('checkout.paytr.bin-detail', ['locale' => app()->getLocale()]) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ bin: binDigits.slice(0, 8) })
                    });
                    const data = await response.json();

                    if (!response.ok || data.status === 'error') {
                        setBinStatus('');
                        return;
                    }

                    if (data.status !== 'success') {
                        setBinStatus('');
                        return;
                    }

                    if (paytrBankEl) paytrBankEl.textContent = data.bank || '-';
                    if (paytrSchemaEl) paytrSchemaEl.textContent = data.schema || '-';
                    if (paytrBrandEl) paytrBrandEl.textContent = data.brand || '-';

                    if (hiddenCardType) {
                        hiddenCardType.value = (data.brand && data.brand !== 'none') ? data.brand : '';
                    }
                    if (hiddenInstallment) {
                        hiddenInstallment.value = '0';
                    }

                    setBinStatus('');
                } catch (error) {
                    setBinStatus('');
                }
            }

            function scheduleBinLookup(digits) {
                if (binLookupTimer) {
                    clearTimeout(binLookupTimer);
                }

                if (digits.length < 8) {
                    resetBinInfo();
                    return;
                }

                const bin = digits.slice(0, 8);
                if (bin === lastBin) {
                    return;
                }

                binLookupTimer = setTimeout(() => {
                    lastBin = bin;
                    fetchBinDetail(bin);
                }, 350);
            }

            cvvInput?.addEventListener('focus', function () {
                card3d?.classList.add('is-flipped');
            });
            cvvInput?.addEventListener('blur', function () {
                card3d?.classList.remove('is-flipped');
            });
            cvvInput?.addEventListener('input', function () {
                if (!previewCvv) return;
                const safe = this.value.replace(/\D/g, '').slice(0, 4);
                previewCvv.textContent = safe !== '' ? safe : '•••';
            });

            if (paytrForm) {
                paytrForm.addEventListener('submit', function () {
                    if (cardInput) {
                        // PayTR test kart dogrulamasi bosluksuz 16 hane bekler.
                        cardInput.value = cardInput.value.replace(/\D/g, '').slice(0, 16);
                    }
                    if (monthInput) {
                        monthInput.value = monthInput.value.replace(/\D/g, '').slice(0, 2);
                    }
                    if (yearInput) {
                        yearInput.value = yearInput.value.replace(/\D/g, '').slice(0, 2);
                    }
                    if (cvvInput) {
                        cvvInput.value = cvvInput.value.replace(/\D/g, '').slice(0, 4);
                    }
                });
            }

            if (previewNumber) {
                previewNumber.textContent = formatMaskedCard('');
            }
        });
    </script>
@endsection

