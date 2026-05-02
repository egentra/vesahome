@extends('admin.layout')

@section('title', 'Banner Yönetimi')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="fw-bold">Banner Yönetimi</h3>

            <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Yeni Banner
            </a>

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
                            <th width="140">Banner</th>
                            <th>Başlık (TR)</th>
                            <th width="100">Sıra</th>
                            <th width="120">Durum</th>
                            <th width="160" class="text-end">İşlem</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($banners as $banner)

                            <tr>

                                <td>
                                    @if($banner->banner_image)
                                        <img src="{{ asset('storage/' . $banner->banner_image) }}"
                                             style="width:120px;height:70px;object-fit:cover;border-radius:6px;">
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $banner->title['tr'] ?? '-' }}</strong>
                                </td>

                                <td>
                                    <span class="badge bg-secondary">{{ $banner->sort_order }}</span>
                                </td>

                                <td>
                                    @if($banner->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Pasif</span>
                                    @endif
                                </td>

                                <td class="text-end">

                                    <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST"
                                          style="display:inline-block"
                                          onsubmit="return confirm('Banner silinsin mi?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    Banner bulunamadı
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection
