@extends('admin.layout')

@section('title','Kategori Yönetimi')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#">Kategori Yönetimi</a>
</li>
<li class="breadcrumb-item active">Kategoriler</li>
@endsection


@section('content')

<div class="content-wrapper">


{{-- HEADER --}}
<section class="content-header border-bottom pb-3 mb-3">
<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center">

<div>
<h1 class="fw-bold mb-1">Kategori Yönetimi</h1>

<small class="text-muted">
Toplam Kategori : {{ $categories->total() }}
</small>
</div>

<a href="{{ route('admin.categories.create') }}"
   class="btn btn-primary shadow-sm px-4">

<i class="fas fa-plus me-2"></i>
Yeni Kategori

</a>

</div>
</div>
</section>



<section class="content">
<div class="container-fluid">


{{-- SUCCESS --}}
@if(session('success'))

<div class="alert alert-success shadow-sm border-0">
<i class="fas fa-check-circle me-2"></i>
{{ session('success') }}
</div>

@endif



<div class="card shadow-sm border-0 rounded-3">

<div class="card-body p-0">


<div class="table-responsive">

<table class="table align-middle mb-0">

<thead class="bg-light">

<tr class="text-muted small text-uppercase">

<th width="80">#</th>
<th>Kategori</th>
<th>Üst Kategori</th>
<th>Durum</th>
<th>Oluşturma</th>
<th width="160" class="text-center">İşlemler</th>

</tr>

</thead>



<tbody>

@forelse($categories as $category)

<tr class="border-bottom">


{{-- ID --}}
<td class="fw-semibold text-muted">

{{ $loop->iteration + ($categories->currentPage()-1) * $categories->perPage() }}

</td>



{{-- CATEGORY --}}
<td>

<div class="d-flex align-items-center">


{{-- IMAGE --}}
<div class="me-3">

@if($category->thumbnail)

<img src="{{ asset('storage/'.$category->thumbnail) }}"
     width="50"
     height="50"
     class="rounded shadow-sm"
     style="object-fit:cover">

@else

<img src="{{ asset('assets/img/no-image.png') }}"
     width="50"
     height="50"
     class="rounded shadow-sm">

@endif

</div>


<div>

<div class="fw-bold">

{{ $category->name_translated }}

</div>

<small class="text-muted">

{{ $category->slug_translated }}

</small>

</div>

</div>

</td>



{{-- PARENT --}}
<td>

@if($category->parent)

<span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2">

{{ $category->parent->name_translated }}

</span>

@else

<span class="text-muted">-</span>

@endif

</td>



{{-- STATUS --}}
<td>

@if($category->is_active)

<span class="badge bg-success px-3 py-2">

<i class="fas fa-circle me-1 small"></i>
Aktif

</span>

@else

<span class="badge bg-danger px-3 py-2">

<i class="fas fa-circle me-1 small"></i>
Pasif

</span>

@endif

</td>



{{-- CREATED --}}
<td class="text-muted small">

{{ $category->created_at->format('d.m.Y') }}

<br>

{{ $category->created_at->format('H:i') }}

</td>



{{-- ACTIONS --}}
<td class="text-center">


<div class="dropdown">

<button class="btn btn-sm btn-light border shadow-sm"
        data-bs-toggle="dropdown">

<i class="fas fa-ellipsis-v"></i>

</button>


<ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">


{{-- EDIT --}}
<li>

<a class="dropdown-item d-flex align-items-center"
   href="{{ route('admin.categories.edit',$category->id) }}">

<i class="fas fa-pen me-2 text-primary"></i>

Düzenle

</a>

</li>


<li>
<hr class="dropdown-divider">
</li>


{{-- DELETE --}}
<li>

<form action="{{ route('admin.categories.destroy',$category->id) }}"
      method="POST"
      onsubmit="return confirm('Kategori silinsin mi?')">

@csrf
@method('DELETE')

<button type="submit"
        class="dropdown-item text-danger d-flex align-items-center">

<i class="fas fa-trash me-2"></i>

Sil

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

<i class="fas fa-folder-open fa-2x mb-3"></i>

<div>Kategori bulunamadı</div>

</td>

</tr>


@endforelse

</tbody>

</table>

</div>

</div>



{{-- PAGINATION --}}
<div class="card-footer bg-white border-0">

<div class="d-flex justify-content-between align-items-center">

<small class="text-muted">

Gösterilen
{{ $categories->firstItem() }}
-
{{ $categories->lastItem() }}

</small>

{{ $categories->links() }}

</div>

</div>


</div>


</div>
</section>


</div>

@endsection
