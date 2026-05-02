@extends('admin.layout')

@section('title', 'Sayfalar')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Sayfalar</h3>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Key</th>
                            <th>Şablon</th>
                            <th>Başlık (TR)</th>
                            <th width="120">Durum</th>
                            <th width="160" class="text-end">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pages as $page)
                            <tr>
                                <td><code>{{ $page->key }}</code></td>
                                <td>{{ $page->template }}</td>
                                <td><strong>{{ $page->hero_title['tr'] ?? '-' }}</strong></td>
                                <td>
                                    @if($page->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Pasif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-warning">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    Sayfa bulunamadı
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

@endsection

