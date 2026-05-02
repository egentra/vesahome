@extends('admin.layout')

@section('title', 'Siparişler')
@section('page_title', 'Sipariş Yönetimi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Siparişler</li>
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

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Sipariş no, müşteri adı veya e-posta">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Durum (Tümü)</option>
                        @foreach(['pending','approved','shipped','delivered','cancelled'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $statusLabels[$status] ?? ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="payment_status" class="form-select">
                        <option value="">Ödeme (Tümü)</option>
                        @foreach(['pending','paid','failed'] as $paymentStatus)
                            <option value="{{ $paymentStatus }}" @selected(request('payment_status') === $paymentStatus)>{{ $paymentLabels[$paymentStatus] ?? ucfirst($paymentStatus) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary w-100">Filtrele</button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-light border w-100">Sıfırla</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Sipariş No</th>
                            <th>Müşteri</th>
                            <th>Tutar</th>
                            <th>Ödeme</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th class="text-end">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="fw-semibold">{{ $order->order_number }}</td>
                                <td>
                                    <div>{{ $order->billing_name }}</div>
                                    <small class="text-muted">{{ $order->billing_email }}</small>
                                </td>
                                <td>{{ number_format((float) $order->grand_total, 2, ',', '.') }} {{ $order->currency }}</td>
                                <td>
                                    @php
                                        $paymentClass = $order->payment_status === 'paid' ? 'bg-success' : ($order->payment_status === 'failed' ? 'bg-danger' : 'bg-warning text-dark');
                                    @endphp
                                    <span class="badge {{ $paymentClass }}">{{ $paymentLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusClass = match ($order->status) {
                                            'completed' => 'bg-success',
                                            'failed', 'cancelled' => 'bg-danger',
                                            'processing' => 'bg-primary',
                                            default => 'bg-warning text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</span>
                                </td>
                                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Detay</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Sipariş bulunamadı.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            {{ $orders->links() }}
        </div>
    </div>
@endsection

