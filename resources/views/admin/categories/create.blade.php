@extends('admin.layout')

@section('title', 'Yeni Kategori')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.categories.index') }}">Kategori Yönetimi</a>
</li>
<li class="breadcrumb-item active">Yeni Kategori</li>
@endsection

@section('content')

<div class="content-wrapper">

{{-- HEADER --}}
<section class="content-header border-bottom pb-3 mb-3">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        <div>
            <h1 class="fw-bold mb-1">Yeni Kategori</h1>
            <small class="text-muted">Kategori bilgilerini girerek yeni kategori oluşturun</small>
        </div>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-light shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Geri Dön
        </a>

    </div>
</section>


<section class="content">
<div class="container-fluid">

{{-- ERROR --}}
@if($errors->any())
<div class="alert alert-danger shadow-sm">
<ul class="mb-0">
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif


<form action="{{ route('admin.categories.store') }}"
      method="POST"
      enctype="multipart/form-data">

@csrf

<div class="row">

{{-- SOL ALAN --}}
<div class="col-lg-8">

<div class="card shadow-sm border-0 mb-4">

<div class="card-header bg-white fw-bold">
Kategori Bilgileri
</div>

<div class="card-body">

{{-- KATEGORİ ADI --}}
<div class="mb-3">
<label class="form-label">Kategori Adı (TR)</label>

<input type="text"
       name="name[tr]"
       class="form-control"
       value="{{ old('name.tr') }}"
       placeholder="Örn: Salon Halıları">
</div>


{{-- AÇIKLAMA --}}
<div class="mb-3">
<label class="form-label">Kategori Açıklaması</label>

<textarea name="description[tr]"
          class="form-control"
          rows="4"
          placeholder="Kategori hakkında açıklama">{{ old('description.tr') }}</textarea>
</div>


<hr>


<h6 class="fw-bold mb-3">SEO Ayarları</h6>


{{-- SEO TITLE --}}
<div class="mb-3">
<label class="form-label">SEO Başlık</label>

<input type="text"
       name="seo_title[tr]"
       class="form-control"
       value="{{ old('seo_title.tr') }}">
</div>


{{-- SEO DESCRIPTION --}}
<div class="mb-3">
<label class="form-label">SEO Açıklama</label>

<textarea name="seo_description[tr]"
          class="form-control"
          rows="3">{{ old('seo_description.tr') }}</textarea>
</div>


{{-- SEO KEYWORDS --}}
<div class="mb-3">
<label class="form-label">SEO Anahtar Kelimeler</label>

<input type="text"
       name="seo_keywords[tr]"
       class="form-control"
       value="{{ old('seo_keywords.tr') }}"
       placeholder="halı, salon halısı, modern halı">
</div>


<hr>

<h6 class="fw-bold mb-3">Kategori Görselleri</h6>


{{-- BANNER IMAGE --}}
<div class="mb-3">

<label class="form-label">
Kategori Banner
</label>

<input type="file"
       name="banner_image"
       class="form-control">

<small class="text-muted">
Önerilen boyut: 1200x400
</small>

</div>


{{-- THUMBNAIL --}}
<div class="mb-3">

<label class="form-label">
Kategori Thumbnail
</label>

<input type="file"
       name="thumbnail"
       class="form-control">

<small class="text-muted">
Önerilen boyut: 400x400
</small>

</div>

</div>
</div>

</div>



{{-- SAĞ ALAN --}}
<div class="col-lg-4">

<div class="card shadow-sm border-0">

<div class="card-header bg-white fw-bold">
Kategori Ayarları
</div>

<div class="card-body">

{{-- ÜST KATEGORİ --}}
<div class="mb-3">

<label class="form-label">
Üst Kategori
</label>

<select name="parent_id" class="form-select">

<option value="">Ana Kategori</option>

@foreach($parents as $parent)

<option value="{{ $parent->id }}"
    {{ old('parent_id') == $parent->id ? 'selected' : '' }}>

{{ $parent->name_translated }}

</option>

@endforeach

</select>

</div>


{{-- TİP --}}
<div class="mb-3">

<label class="form-label">
Kategori Tipi
</label>

<select name="type" class="form-select">

<option value="">Genel</option>

<option value="usage"
{{ old('type') == 'usage' ? 'selected' : '' }}>
Kullanım
</option>

<option value="pattern"
{{ old('type') == 'pattern' ? 'selected' : '' }}>
Desen
</option>

</select>

</div>


{{-- ORDER --}}
<div class="mb-3">

<label class="form-label">
Sıra
</label>

<input type="number"
       name="order"
       class="form-control"
       value="{{ old('order',0) }}">

</div>


{{-- ACTIVE --}}
<div class="form-check form-switch mb-3">

<input type="checkbox"
       name="is_active"
       value="1"
       class="form-check-input"
       {{ old('is_active',1) ? 'checked' : '' }}>

<label class="form-check-label">
Aktif
</label>

</div>


<button class="btn btn-primary w-100">

<i class="fas fa-save me-2"></i>
Kategoriyi Kaydet

</button>

</div>
</div>

</div>

</div>

</form>

</div>
</section>

</div>

@endsection
