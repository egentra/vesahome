@extends('admin.layout')

@section('title', 'Müşteriler')
@section('page_title', 'Müşteri Yönetimi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Müşteriler</li>
@endsection

@section('content')
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="row g-2">
                <div class="col-md-8">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Ad, e-posta veya telefon">
                </div>
                <div class="col-md-2">
                    <select name="is_active" class="form-select">
                        <option value="">Durum (Tümü)</option>
                        <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                        <option value="0" @selected(request('is_active') === '0')>Pasif</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-primary w-100">Filtrele</button>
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
                            <th>Müşteri</th>
                            <th>İletişim</th>
                            <th>Sipariş</th>
                            <th>Toplam Harcama</th>
                            <th>Durum</th>
                            <th>Kayıt</th>
                            <th class="text-end">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td class="fw-semibold">{{ $customer->name }}</td>
                                <td>
                                    <div>{{ $customer->email }}</div>
                                    <small class="text-muted">{{ $customer->phone ?: '-' }}</small>
                                </td>
                                <td>{{ number_format((int) $customer->orders_count) }}</td>
                                <td>{{ number_format((float) ($customer->orders_sum_grand_total ?? 0), 2, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $customer->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $customer->is_active ? 'Aktif' : 'Pasif' }}
                                    </span>
                                </td>
                                <td>{{ $customer->created_at->format('d.m.Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">Detay</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Müşteri bulunamadı.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            {{ $customers->links() }}
        </div>
    </div>
@endsection

