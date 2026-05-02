@extends('admin.layout')

@section('title', 'Ürün Yorumları')
@section('page_title', 'Ürün Yorum Onayı')

@section('content')
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.product-comments.index') }}" class="row g-2">
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Durum (Tümü)</option>
                        <option value="pending" @selected(request('status') === 'pending')>Onay Bekleyen</option>
                        <option value="approved" @selected(request('status') === 'approved')>Onaylanan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.product-comments.index') }}" class="btn btn-light border w-100">Sıfırla</a>
                </div>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ürün</th>
                        <th>Kullanıcı</th>
                        <th>Puan</th>
                        <th>Yorum</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                        <th class="text-end">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comments as $comment)
                        @php
                            $product = $comment->productDetail?->product;
                        @endphp
                        <tr>
                            <td>
                                @if($product)
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="fw-semibold">
                                        {{ $product->name_translated }}
                                    </a>
                                @else
                                    <span class="text-muted">Silinmiş Ürün</span>
                                @endif
                            </td>
                            <td>{{ $comment->user?->name ?? 'Misafir' }}</td>
                            <td>{{ $comment->rating }}/5</td>
                            <td style="max-width: 420px;">{{ $comment->comment }}</td>
                            <td>
                                @if($comment->approved)
                                    <span class="badge bg-success">Onaylandı</span>
                                @else
                                    <span class="badge bg-warning text-dark">Bekliyor</span>
                                @endif
                            </td>
                            <td>{{ $comment->created_at?->format('d.m.Y H:i') }}</td>
                            <td class="text-end">
                                @if(!$comment->approved)
                                    <form method="POST" action="{{ route('admin.product-comments.approve', $comment->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-success">Onayla</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.product-comments.reject', $comment->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-secondary">Onayı Kaldır</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Henüz yorum bulunmuyor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white">
            {{ $comments->links() }}
        </div>
    </div>
@endsection

