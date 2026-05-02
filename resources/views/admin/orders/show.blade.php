@extends('admin.layout')

@section('title', 'Sipariş Detayı')
@section('page_title', 'Sipariş Detayı')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Siparişler</a></li>
    <li class="breadcrumb-item active">{{ $order->order_number }}</li>
@endsection

@section('content')
    @php
        $statusLabels = [
            'pending' => 'Beklemede',
            'approved' => 'Onaylandı',
            'shipped' => 'Kargoda',
            'delivered' => 'Teslim edildi',
            'cancelled' => 'İptal',
            'processing' => 'İşleniyor',
            'completed' => 'Tamamlandı',
            'failed' => 'Başarısız',
        ];
        $paymentLabels = [
            'pending' => 'Beklemede',
            'paid' => 'Ödendi',
            'failed' => 'Başarısız',
        ];
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Sipariş No</div>
                    <div class="fw-semibold">{{ $order->order_number }}</div>
                    <hr>
                    <div class="text-muted small">Durum</div>
                    <div>{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</div>
                    <hr>
                    <div class="text-muted small">Ödeme Durumu</div>
                    <div>{{ $paymentLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Müşteri</div>
                    <div class="fw-semibold">{{ $order->billing_name }}</div>
                    <div class="small">{{ $order->billing_email }}</div>
                    <div class="small">{{ $order->billing_phone }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Toplam</div>
                    <div class="fw-semibold">{{ number_format((float) $order->grand_total, 2, ',', '.') }} {{ $order->currency }}</div>
                    <hr>
                    <div class="small">Ara Toplam: {{ number_format((float) $order->subtotal, 2, ',', '.') }}</div>
                    <div class="small">İndirim: {{ number_format((float) $order->discount_total, 2, ',', '.') }}</div>
                    <div class="small">Kargo: {{ number_format((float) $order->shipping_total, 2, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
            <span>Sipariş Süreci</span>
            <span class="badge bg-light text-dark border">
                {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
            </span>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="row g-3 align-items-end">
                @csrf
                @method('PATCH')

                <div class="col-md-4">
                    <label class="form-label">Durum</label>
                    <select name="status" class="form-select" required>
                        @foreach(['pending','approved','shipped','delivered','cancelled'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $order->status) === $st)>
                                {{ $statusLabels[$st] ?? ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Durum değişince ilgili e-postalara bildirim gider.</div>
                </div>

                <div class="col-md-5">
                    <label class="form-label">Kargo takip numarası</label>
                    <input
                        name="shipping_tracking_number"
                        type="text"
                        class="form-control"
                        value="{{ old('shipping_tracking_number', $order->shipping_tracking_number) }}"
                        placeholder="Örn: YK123456789TR">
                    <div class="form-text">“shipped” (kargoda) durumunda zorunlu.</div>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary w-100">Güncelle</button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-light border w-100">Listeye dön</a>
                </div>
            </form>

            <hr>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">Onaylandı</div>
                    <div class="fw-semibold">{{ $order->approved_at?->format('d.m.Y H:i') ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Kargoya verildi</div>
                    <div class="fw-semibold">{{ $order->shipped_at?->format('d.m.Y H:i') ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Teslim edildi</div>
                    <div class="fw-semibold">{{ $order->delivered_at?->format('d.m.Y H:i') ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">Sipariş Ürünleri</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ürün</th>
                            <th>Ölçü</th>
                            <th>Adet</th>
                            <th>Birim Fiyat</th>
                            <th>Toplam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->items as $item)
                            <tr>
                                <td>{{ $item->name_translated ?: '-' }}</td>
                                <td>{{ $item->size_label ?: ($item->is_custom_size ? 'Özel Ölçü' : '-') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->getUnitPrice(), 2, ',', '.') }} {{ $item->currency }}</td>
                                <td>{{ number_format($item->getTotalPrice(), 2, ',', '.') }} {{ $item->currency }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Ürün satırı bulunamadı.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

