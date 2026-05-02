@extends('admin.layout')

@section('title', 'Ölçü Paketleri')
@section('header_title', 'Ölçü Paketleri')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Ölçü Paketleri</h1>
                <a href="{{ route('admin.size-packages.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Yeni Paket
                </a>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Paket Adı</th>
                                        <th>Açıklama</th>
                                        <th>Ölçü Sayısı</th>
                                        <th>Durum</th>
                                        <th class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($packages as $package)
                                        <tr>
                                            <td class="fw-semibold">{{ $package->name }}</td>
                                            <td>{{ $package->description ?: '-' }}</td>
                                            <td>{{ $package->items_count }}</td>
                                            <td>
                                                @if($package->is_active)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Pasif</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.size-packages.edit', $package->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                                                <form action="{{ route('admin.size-packages.destroy', $package->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Paket silinsin mi?')">Sil</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">Henüz ölçü paketi yok.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        {{ $packages->links() }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

