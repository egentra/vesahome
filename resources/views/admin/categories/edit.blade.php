@extends('admin.layout')

@section('title', 'Kategori Düzenle')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.categories.index') }}">Kategori Yönetimi</a>
    </li>
    <li class="breadcrumb-item active">Kategori Düzenle</li>
@endsection

@section('content')
    <div class="content-wrapper">
        <section class="content-header border-bottom pb-3 mb-3">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold mb-1">Kategori Düzenle</h1>
                    <small class="text-muted">Kategori bilgilerini güncelleyin</small>
                </div>

                <a href="{{ route('admin.categories.index') }}" class="btn btn-light shadow-sm">
                    <i class="fas fa-arrow-left me-2"></i> Geri Dön
                </a>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-white fw-bold">Kategori Bilgileri</div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Kategori Adı (TR)</label>
                                        <input type="text" name="name[tr]" class="form-control" value="{{ old('name.tr', data_get($category->name, 'tr')) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Kategori Açıklaması (TR)</label>
                                        <textarea name="description[tr]" class="form-control" rows="4">{{ old('description.tr', data_get($category->description, 'tr')) }}</textarea>
                                    </div>

                                    <hr>
                                    <h6 class="fw-bold mb-3">SEO Ayarları</h6>

                                    <div class="mb-3">
                                        <label class="form-label">SEO Başlık (TR)</label>
                                        <input type="text" name="seo_title[tr]" class="form-control" value="{{ old('seo_title.tr', data_get($category->seo_title, 'tr')) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">SEO Açıklama (TR)</label>
                                        <textarea name="seo_description[tr]" class="form-control" rows="3">{{ old('seo_description.tr', data_get($category->seo_description, 'tr')) }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">SEO Anahtar Kelimeler (TR)</label>
                                        <input type="text" name="seo_keywords[tr]" class="form-control" value="{{ old('seo_keywords.tr', data_get($category->seo_keywords, 'tr')) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white fw-bold">Kategori Ayarları</div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Üst Kategori</label>
                                        <select name="parent_id" class="form-select">
                                            <option value="">Ana Kategori</option>
                                            @foreach($parents as $parent)
                                                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>
                                                    {{ $parent->name_translated }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Kategori Tipi</label>
                                        <select name="type" class="form-select">
                                            <option value="">Genel</option>
                                            <option value="usage" @selected(old('type', $category->type) === 'usage')>Kullanım</option>
                                            <option value="pattern" @selected(old('type', $category->type) === 'pattern')>Desen</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Sıra</label>
                                        <input type="number" name="order" class="form-control" value="{{ old('order', $category->order) }}">
                                    </div>

                                    <div class="form-check form-switch mb-3">
                                        <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label">Aktif</label>
                                    </div>

                                    <button class="btn btn-primary w-100">
                                        <i class="fas fa-save me-2"></i> Kategoriyi Güncelle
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

