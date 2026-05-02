@extends('admin.layout')
@section('title', 'Kupon Düzenle')
@section('page_title', 'Kupon Düzenle')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.coupons.index') }}">Kupon Yönetimi</a></li>
    <li class="breadcrumb-item active">Kupon Düzenle</li>
@endsection

@section('content')

<div class="container-fluid">
    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">

                {{-- CODE --}}
                <div class="mb-3">
                    <label>Kod</label>
                    <input type="text" name="code"
                        value="{{ old('code', $coupon->code) }}"
                        class="form-control">
                </div>

                {{-- TYPE --}}
                <div class="mb-3">
                    <label>Tip</label>
                    <select name="type" id="type" class="form-control">
                        <option value="percent" @selected(old('type', $coupon->type)=='percent')>Yüzde</option>
                        <option value="fixed" @selected(old('type', $coupon->type)=='fixed')>Sabit</option>
                    </select>
                </div>

                {{-- VALUE --}}
                <div class="mb-3">
                    <label>Değer</label>
                    <input type="number" step="0.01" name="value"
                        value="{{ old('value', $coupon->value) }}"
                        class="form-control">
                </div>

                {{-- CURRENCY --}}
                <div class="mb-3" id="currencyWrapper">
                    <label>Para Birimi</label>
                    <select name="currency" class="form-control">
                        <option value="">Seçiniz</option>
                        <option value="TRY" @selected(old('currency', $coupon->currency)=='TRY')>TRY</option>
                        <option value="USD" @selected(old('currency', $coupon->currency)=='USD')>USD</option>
                        <option value="EUR" @selected(old('currency', $coupon->currency)=='EUR')>EUR</option>
                    </select>
                </div>

                {{-- MIN CART --}}
                <div class="mb-3">
                    <label>Min Sepet Tutarı</label>
                    <input type="number" step="0.01" name="min_cart_amount"
                        value="{{ old('min_cart_amount', $coupon->min_cart_amount) }}"
                        class="form-control">
                </div>

                {{-- MAX DISCOUNT --}}
                <div class="mb-3">
                    <label>Maksimum İndirim</label>
                    <input type="number" step="0.01" name="max_discount_amount"
                        value="{{ old('max_discount_amount', $coupon->max_discount_amount) }}"
                        class="form-control">
                </div>

                {{-- USAGE LIMIT --}}
                <div class="mb-3">
                    <label>Kullanım Limiti</label>
                    <input type="number" name="usage_limit"
                        value="{{ old('usage_limit', $coupon->usage_limit) }}"
                        class="form-control">
                </div>

                {{-- USER LIMIT --}}
                <div class="mb-3">
                    <label>Kullanıcı Başı Limit</label>
                    <input type="number" name="usage_per_user"
                        value="{{ old('usage_per_user', $coupon->usage_per_user) }}"
                        class="form-control">
                </div>

                {{-- START --}}
                <div class="mb-3">
                    <label>Başlangıç</label>
                    <input type="datetime-local" name="starts_at"
                        value="{{ old('starts_at', optional($coupon->starts_at)->format('Y-m-d\TH:i')) }}"
                        class="form-control">
                </div>

                {{-- END --}}
                <div class="mb-3">
                    <label>Bitiş</label>
                    <input type="datetime-local" name="expires_at"
                        value="{{ old('expires_at', optional($coupon->expires_at)->format('Y-m-d\TH:i')) }}"
                        class="form-control">
                </div>

                {{-- ACTIVE --}}
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1"
                        class="form-check-input"
                        {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label">Aktif</label>
                </div>

                {{-- AUTO DESCRIPTION --}}
                <div class="mb-3">
                    <label>Kupon Açıklaması (Otomatik)</label>

                    <div id="descriptionPreview"
                        class="form-control"
                        style="min-height:80px; background:#f8f9fa;">
                        {{ $coupon->getDescription('tr') }}
                    </div>
                </div>

                {{-- SUBMIT --}}
                <button class="btn btn-primary">Güncelle</button>

            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')

<script>
document.addEventListener("DOMContentLoaded", function () {

    // helpers
    function formatDate(date) {
        if (!date) return '';
        let d = new Date(date);
        return d.toLocaleDateString('tr-TR', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    function formatMoney(val, currency) {
        if (!val) return '';
        return new Intl.NumberFormat('tr-TR').format(val) + ' ' + (currency || 'TL');
    }

    function toggleCurrency() {
        let typeEl = document.getElementById('type');
        let wrapper = document.getElementById('currencyWrapper');

        if (!typeEl || !wrapper) return;

        wrapper.style.display = (typeEl.value === 'percent') ? 'none' : 'block';
    }

    function generateDescription() {

        let typeEl = document.querySelector('[name="type"]');
        let valueEl = document.querySelector('[name="value"]');
        let currencyEl = document.querySelector('[name="currency"]');

        let minCartEl = document.querySelector('[name="min_cart_amount"]');
        let maxDiscountEl = document.querySelector('[name="max_discount_amount"]');
        let usageLimitEl = document.querySelector('[name="usage_limit"]');
        let usageUserEl = document.querySelector('[name="usage_per_user"]');

        let startEl = document.querySelector('[name="starts_at"]');
        let endEl = document.querySelector('[name="expires_at"]');

        if (!typeEl) return;

        let type = typeEl.value;
        let value = valueEl?.value;
        let currency = currencyEl?.value;

        let minCart = minCartEl?.value;
        let maxDiscount = maxDiscountEl?.value;
        let usageLimit = usageLimitEl?.value;
        let usageUser = usageUserEl?.value;

        let start = startEl?.value;
        let end = endEl?.value;

        let text = '';

        if (start && end) {
            text += `${formatDate(start)} - ${formatDate(end)} tarihleri arasında geçerlidir. `;
        }

        if (usageLimit) {
            text += `Toplam ${usageLimit} kullanım ile sınırlıdır. `;
        }

        if (usageUser) {
            text += `Her kullanıcı en fazla ${usageUser} kez kullanabilir. `;
        }

        if (minCart) {
            text += `Minimum sepet tutarı ${formatMoney(minCart, currency)} olmalıdır. `;
        }

        if (maxDiscount) {
            text += `Maksimum ${formatMoney(maxDiscount, currency)} indirim uygulanır. `;
        }

        if (type === 'percent') {
            text += `%${value} indirim sağlar.`;
        } else {
            text += `${formatMoney(value, currency)} indirim uygulanır.`;
        }

        let preview = document.getElementById('descriptionPreview');
        if (preview) {
            preview.innerText = text;
        }
    }

    // sadece gerekli alanlara event bağla
    const fields = [
        'type',
        'value',
        'currency',
        'min_cart_amount',
        'max_discount_amount',
        'usage_limit',
        'usage_per_user',
        'starts_at',
        'expires_at'
    ];

    fields.forEach(name => {
        const el = document.querySelector(`[name="${name}"]`);
        if (el) {
            el.addEventListener('input', function () {
                toggleCurrency();
                generateDescription();
            });
        }
    });

    // init
    toggleCurrency();

    // sadece boşsa generate et
    if (!document.getElementById('descriptionPreview').innerText.trim()) {
        generateDescription();
    }
});
</script>

@endsection
