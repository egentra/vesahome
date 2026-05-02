@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Yönetim Paneli')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#">Admin</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

<div class="row">

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Toplam Sipariş</p>
                        <h4 class="fw-bold mb-0">{{ number_format($totalOrders) }}</h4>
                    </div>
                    <div class="text-primary fs-2">
                        <i class="bi bi-bag-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Ödenen Ciro (TRY)</p>
                        <h4 class="fw-bold mb-0">₺{{ number_format((float) $paidRevenueTry, 2, ',', '.') }}</h4>
                    </div>
                    <div class="text-success fs-2">
                        <i class="bi bi-currency-exchange"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Toplam Ürün</p>
                        <h4 class="fw-bold mb-0">{{ number_format($totalProducts) }}</h4>
                    </div>
                    <div class="text-warning fs-2">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Toplam Müşteri</p>
                        <h4 class="fw-bold mb-0">{{ number_format($totalCustomers) }}</h4>
                    </div>
                    <div class="text-info fs-2">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0 fw-semibold">Son Siparişler</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Müşteri</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="fw-semibold text-decoration-none">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td>{{ $order->billing_name }}</td>
                                <td>{{ number_format((float) $order->grand_total, 2, ',', '.') }} {{ $order->currency }}</td>
                                <td>
                                    @php
                                        $statusClass = match ($order->status) {
                                            'completed' => 'bg-success',
                                            'failed', 'cancelled' => 'bg-danger',
                                            'processing' => 'bg-primary',
                                            default => 'bg-warning text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Henüz sipariş yok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0 fw-semibold">Hızlı İşlemler</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-plus-circle me-2"></i> Yeni Ürün Ekle
                </a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100 mb-2">
                    <i class="bi bi-receipt me-2"></i> Siparişleri Gör
                </a>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-dark w-100">
                    <i class="bi bi-people me-2"></i> Müşterileri Gör
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0 mt-3">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Bugünkü Sipariş</span>
                    <strong>{{ number_format($todayOrders) }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Bekleyen Sipariş</span>
                    <strong>{{ number_format($pendingOrders) }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Bugün Yeni Müşteri</span>
                    <strong>{{ number_format($newCustomersToday) }}</strong>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
