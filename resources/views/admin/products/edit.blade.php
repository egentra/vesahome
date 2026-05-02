@extends('admin.layout')

@section('title', 'Ürünü Düzenle')
@section('page_title', 'Ürün Düzenleme')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Ürünler</a></li>
    <li class="breadcrumb-item active">Düzenle</li>
@endsection

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <div class="content-wrapper">
        <section class="content-header border-bottom pb-3 mb-3">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold mb-1">Ürünü Düzenle</h1>
                    <small class="text-muted">Create ile aynı alanlar üzerinden ürünü güncelleyin.</small>
                </div>
                <a href="{{ route('admin.products.index') }}" class="btn btn-light shadow-sm">
                    <i class="fas fa-arrow-left me-2"></i> Ürün Listesine Dön
                </a>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @php
                    $detail = $product->detail;
                    $selectedCategoryIds = old('category_ids', $product->categories->pluck('id')->all());
                    $selectedCategoryIds = array_map('strval', $selectedCategoryIds);
                    $existingTags = [];
                    if (is_array($detail?->tags)) {
                        $existingTags = data_get($detail->tags, 'tr', $detail->tags);
                        if (!is_array($existingTags)) {
                            $existingTags = [];
                        }
                    }
                @endphp

                <form method="POST" action="{{ route('admin.products.update', $product->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold">Genel Bilgiler</div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="fw-bold form-label">Ürün Adı *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name_translated) }}" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="fw-bold form-label">Kategoriler *</label>
                                    <select name="category_ids[]" class="form-select js-category-select" multiple required>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ in_array((string) $category->id, $selectedCategoryIds, true) ? 'selected' : '' }}>
                                                {{ data_get($category->name, 'tr') ?: $category->name_translated }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="fw-bold form-label">Marka</label>
                                    <select name="brand_id" class="form-select">
                                        <option value="">Seçiniz</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ (string) old('brand_id', $detail?->brand_id) === (string) $brand->id ? 'selected' : '' }}>
                                                {{ $brand->display_name ?? $brand->name ?? ('Marka #' . $brand->id) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="fw-bold form-label">Koleksiyon *</label>
                                    <select name="collection_id" class="form-select" required>
                                        <option value="">Seçiniz</option>
                                        @foreach($collections as $collection)
                                            <option value="{{ $collection->id }}" {{ (string) old('collection_id', $product->collection_id) === (string) $collection->id ? 'selected' : '' }}>
                                                {{ $collection->display_name ?? $collection->name_translated ?? data_get($collection->name, 'tr') ?? ('Koleksiyon #' . $collection->id) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="fw-bold form-label">SKU *</label>
                                    <input type="text" name="sku" class="form-control" value="{{ old('sku', $detail?->sku) }}" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="fw-bold form-label">Stok *</label>
                                    <input type="number" name="stock" min="0" class="form-control" value="{{ old('stock', $detail?->stock ?? 0) }}" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="fw-bold form-label">Durum</label>
                                    <select name="is_active" class="form-select">
                                        <option value="1" {{ (string) old('is_active', $product->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ (string) old('is_active', $product->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Pasif</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="fw-bold form-label">Ürün Açıklaması</label>
                                    <textarea name="description" rows="5" class="form-control" placeholder="Ürün açıklamasını buraya yazın...">{{ old('description', $product->description_translated) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold">Fiyatlandırma</div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <label class="form-label">m² Fiyat (TRY)</label>
                                    <input type="number" step="0.01" name="price_try" value="{{ old('price_try', $detail?->price_try) }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">m² Fiyat (USD)</label>
                                    <input type="number" step="0.01" name="price_usd" value="{{ old('price_usd', $detail?->price_usd) }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">m² Fiyat (EUR)</label>
                                    <input type="number" step="0.01" name="price_eur" value="{{ old('price_eur', $detail?->price_eur) }}" class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">İndirim Fiyatı (TRY)</label>
                                    <input type="number" step="0.01" name="discount_price_try" value="{{ old('discount_price_try', $detail?->discount_price_try) }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">İndirim Fiyatı (USD)</label>
                                    <input type="number" step="0.01" name="discount_price_usd" value="{{ old('discount_price_usd', $detail?->discount_price_usd) }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">İndirim Fiyatı (EUR)</label>
                                    <input type="number" step="0.01" name="discount_price_eur" value="{{ old('discount_price_eur', $detail?->discount_price_eur) }}" class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">İndirim Bitiş Tarihi</label>
                                    <input type="datetime-local" name="discount_expires_at"
                                           value="{{ old('discount_expires_at', optional($detail?->discount_expires_at)->format('Y-m-d\\TH:i')) }}"
                                           class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold">Etiketler</div>
                        <div class="card-body">
                            <input type="text" id="tagsInput" class="form-control" placeholder="Örn: modern, salon, krem">
                            <div id="tagsContainer" class="mt-2 d-flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light border px-4">İptal</a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-2"></i> Değişiklikleri Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const categorySelect = document.querySelector('.js-category-select');
            if (categorySelect) {
                new TomSelect(categorySelect, {
                    plugins: ['remove_button'],
                    create: false,
                    maxItems: null,
                    placeholder: 'Kategori arayın ve seçin...',
                    hidePlaceholder: true,
                    closeAfterSelect: false,
                    render: {
                        no_results: function () {
                            return '<div class="no-results">Sonuç bulunamadı.</div>';
                        }
                    }
                });
            }

            const input = document.getElementById("tagsInput");
            const container = document.getElementById("tagsContainer");
            let tags = @json(old('tags', $existingTags));

            function renderTags() {
                container.innerHTML = "";
                tags.forEach((tag, index) => {
                    const tagEl = document.createElement("span");
                    tagEl.className = "badge bg-primary px-3 py-2";
                    tagEl.innerHTML = `
                        ${tag}
                        <button type="button" class="btn-close btn-close-white btn-sm ms-2" data-index="${index}"></button>
                        <input type="hidden" name="tags[]" value="${tag}">
                    `;
                    container.appendChild(tagEl);
                });
            }

            function addTag(value) {
                value = (value || '').trim();
                if (!value || tags.includes(value)) return;
                tags.push(value);
                renderTags();
            }

            input?.addEventListener("keydown", function (e) {
                if (e.key === "Enter" || e.key === ",") {
                    e.preventDefault();
                    const values = input.value.split(",");
                    values.forEach(v => addTag(v));
                    input.value = "";
                }
            });

            container?.addEventListener("click", function (e) {
                if (e.target.classList.contains("btn-close")) {
                    const index = parseInt(e.target.getAttribute("data-index"), 10);
                    if (!Number.isNaN(index)) {
                        tags.splice(index, 1);
                        renderTags();
                    }
                }
            });

            renderTags();
        });
    </script>
@endpush
