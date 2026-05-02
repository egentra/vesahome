@extends('admin.layout')

@section('title', 'Müşteri Detayı')
@section('page_title', 'Müşteri Detayı')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.customers.index') }}">Müşteriler</a></li>
    <li class="breadcrumb-item active">{{ $user->name }}</li>
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Müşteri Bilgisi</h6>
                    <div class="mb-2"><span class="text-muted">Ad Soyad:</span> {{ $user->name }}</div>
                    <div class="mb-2"><span class="text-muted">E-posta:</span> {{ $user->email }}</div>
                    <div class="mb-2"><span class="text-muted">Telefon:</span> {{ $user->phone ?: '-' }}</div>
                    <div><span class="text-muted">Durum:</span> {{ $user->is_active ? 'Aktif' : 'Pasif' }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Sipariş Özeti</h6>
                    <div class="mb-2"><span class="text-muted">Toplam Sipariş:</span> {{ number_format((int) ($totals->total_orders ?? 0)) }}</div>
                    <div><span class="text-muted">Toplam Harcama:</span> {{ number_format((float) ($totals->total_spent ?? 0), 2, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">Müşterinin Siparişleri</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Sipariş No</th>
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
                                <td>{{ $order->order_number }}</td>
                                <td>{{ number_format((float) $order->grand_total, 2, ',', '.') }} {{ $order->currency }}</td>
                                <td>{{ ucfirst($order->payment_status) }}</td>
                                <td>{{ ucfirst($order->status) }}</td>
                                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Sipariş</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Sipariş bulunamadı.</td>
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

