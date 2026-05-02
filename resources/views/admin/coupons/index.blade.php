@extends('admin.layout')

@section('title','Kupon Yönetimi')
@section('page_title', 'Kupon Yönetimi')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#">Kupon Yönetimi</a>
</li>
<li class="breadcrumb-item active">Kuponlar</li>
@endsection

@section('content')

<div class="content-wrapper">
    <section class="content-header border-bottom pb-3 mb-3">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fw-bold mb-1">Kupon Yönetimi</h1>
                <small class="text-muted">Toplam Kupon: {{ $coupons->total() }}</small>
            </div>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary shadow-sm px-4">
                <i class="fas fa-plus me-2"></i> Yeni Kupon
            </a>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success shadow-sm border-0">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                    <tr>
                        <th>Kod</th>
                        <th>Tip</th>
                        <th>Değer</th>
                        <th>Açıklama</th>
                        <th>Kullanım</th>
                        <th>Toplam İndirim</th>
                        <th>Durum</th>
                        <th>Bitiş</th>
                        <th width="160" class="text-center">İşlem</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>

                            {{-- CODE --}}
                            <td>
                                <strong>{{ $coupon->code }}</strong>
                            </td>

                            {{-- TYPE --}}
                            <td>
                                @if($coupon->type == 'percent')
                                    <span class="badge bg-info">% İndirim</span>
                                @else
                                    <span class="badge bg-secondary">Sabit</span>
                                @endif
                            </td>

                            {{-- VALUE --}}
                            <td>
                                @if($coupon->type == 'percent')
                                    <strong>%{{ $coupon->value }}</strong>
                                @else
                                    <strong>
                                        {{ number_format($coupon->value, 0, ',', '.') }}
                                        {{ $coupon->currency }}
                                    </strong>
                                @endif
                            </td>

                            {{-- DESCRIPTION --}}
                            <td style="max-width:350px; font-size:13px;">
                                {{ Str::limit($coupon->getDescription('tr'), 120) }}
                            </td>

                            {{-- USAGE --}}
                            <td>
                                <strong>{{ $coupon->used_count }}</strong>
                                @if($coupon->usage_limit)
                                    / {{ $coupon->usage_limit }}
                                @endif
                            </td>

                            {{-- TOTAL DISCOUNT --}}
                            <td>
                                {{ number_format($coupon->total_discount_amount, 0, ',', '.') }}
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if(!$coupon->is_active)
                                    <span class="badge bg-secondary">Pasif</span>
                                @elseif($coupon->expires_at && now()->gt($coupon->expires_at))
                                    <span class="badge bg-danger">Süresi Dolmuş</span>
                                @else
                                    <span class="badge bg-success">Aktif</span>
                                @endif
                            </td>

                            {{-- EXPIRE DATE --}}
                            <td>
                                @if($coupon->expires_at)
                                    {{ $coupon->expires_at->format('d.m.Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- ACTION --}}
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border shadow-sm" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.coupons.edit', $coupon) }}">
                                                <i class="fas fa-pen me-2 text-primary"></i>Düzenle
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Silmek istiyor musunuz?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger d-flex align-items-center" type="submit">
                                                    <i class="fas fa-trash me-2"></i>Sil
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                Kupon bulunamadı.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0">
                    {{ $coupons->links() }}
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
