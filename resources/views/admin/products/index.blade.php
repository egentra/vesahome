@extends('admin.layout')

@section('title', 'Ürünler')
@section('page_title', 'Ürün Yönetimi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Ürünler</li>
@endsection

@section('content')
    <div class="content-wrapper">
        <section class="content-header border-bottom pb-3 mb-3">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1">Ürün Yönetimi</h1>
                        <small class="text-muted">Toplam {{ number_format($products->total()) }} ürün listeleniyor.</small>
                    </div>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary shadow-sm px-4">
                        <i class="fas fa-plus me-2"></i> Yeni Ürün Ekle
                    </a>
                </div>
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
                                    <tr class="text-muted small text-uppercase">
                                        <th width="70">#</th>
                                        <th>Ürün</th>
                                        <th>Kategori</th>
                                        <th>Durum</th>
                                        <th>Oluşturulma</th>
                                        <th width="160" class="text-center">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($products as $product)
                                        <tr class="border-bottom">
                                            <td class="fw-semibold text-muted">#{{ $product->id }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        <img src="{{ $product->main_image }}"
                                                            width="56"
                                                            height="56"
                                                            class="rounded shadow-sm"
                                                            style="object-fit:cover;"
                                                            alt="{{ $product->name_translated }}">
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $product->name_translated }}</div>
                                                        <small class="text-muted">{{ $product->slug_translated }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2">
                                                    {{ $product->category_names ?: '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($product->is_active)
                                                    <span class="badge bg-success px-3 py-2">Aktif</span>
                                                @else
                                                    <span class="badge bg-danger px-3 py-2">Pasif</span>
                                                @endif
                                            </td>
                                            <td class="text-muted small">
                                                {{ $product->created_at->format('d.m.Y') }}<br>
                                                {{ $product->created_at->format('H:i') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light border shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                        <li>
                                                            <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.products.edit', $product->id) }}">
                                                                <i class="fas fa-pen me-2 text-primary"></i>Düzenle
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Bu ürün silinsin mi?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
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
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="fas fa-box-open fa-2x mb-3"></i>
                                                <div>Henüz ürün kaydı bulunmuyor.</div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                @if($products->total() > 0)
                                    {{ $products->firstItem() }} - {{ $products->lastItem() }} arası gösteriliyor
                                @else
                                    Kayıt yok
                                @endif
                            </small>
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection


