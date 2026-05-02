@extends('admin.layout')

@section('title', 'Yeni Ürün Oluştur')
@section('page_title', 'Yeni Ürün Oluştur')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Ürünler</a></li>
    <li class="breadcrumb-item active">Yeni Ürün</li>
@endsection

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">

    <div class="content-wrapper">
        <section class="content-header border-bottom pb-3 mb-3">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold mb-1">Yeni Ürün Oluştur</h1>
                    <small class="text-muted">Ürünün temel bilgilerini, fiyatlarını ve ölçülerini girin.</small>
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

                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold">Genel Bilgiler</div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="fw-bold form-label">Ürün Adı *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="fw-bold form-label">Kategoriler *</label>
                                    <select name="category_ids[]" class="form-select js-category-select" multiple required>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ in_array((string) $category->id, array_map('strval', old('category_ids', [])), true) ? 'selected' : '' }}>
                                                {{ data_get($category->name, 'tr') ?: $category->name_translated }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Birden fazla seçim için Ctrl (Windows) / Cmd (Mac) kullanın.</small>
                                </div>

                                <div class="col-md-3">
                                    <label class="fw-bold form-label">Marka</label>
                                    <select name="brand_id" class="form-select">
                                        <option value="">Seçiniz</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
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
                                            <option value="{{ $collection->id }}" {{ (string) old('collection_id') === (string) $collection->id ? 'selected' : '' }}>
                                                {{ $collection->display_name ?? $collection->name_translated ?? data_get($collection->name, 'tr') ?? ('Koleksiyon #' . $collection->id) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Ürünler tek bir koleksiyona bağlıdır.</small>
                                </div>

                                <div class="col-md-4">
                                    <label class="fw-bold form-label">SKU *</label>
                                    <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="fw-bold form-label">Stok *</label>
                                    <input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="fw-bold form-label">Durum</label>
                                    <select name="is_active" class="form-select">
                                        <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Pasif</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="fw-bold form-label">Ürün Açıklaması</label>
                                    <textarea name="description" rows="5" class="form-control" placeholder="Ürün açıklamasını buraya yazın...">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold">Medya ve Etiketler</div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label class="fw-bold form-label">Ürün Görselleri</label>
                                    <input type="file" name="images[]" class="form-control" multiple>
                                    <small class="text-muted">Birden fazla görsel seçebilirsiniz (jpg, jpeg, png, webp).</small>
                                </div>

                                <div class="col-12">
                                    <label class="fw-bold form-label">Etiketler</label>
                                    <input type="text" id="tagsInput" class="form-control" placeholder="Örn: modern, salon, krem">
                                    <div id="tagsContainer" class="mt-2 d-flex flex-wrap gap-2"></div>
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
                                    <input type="number" step="0.01" name="price_try" value="{{ old('price_try') }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">m² Fiyat (USD)</label>
                                    <input type="number" step="0.01" name="price_usd" value="{{ old('price_usd') }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">m² Fiyat (EUR)</label>
                                    <input type="number" step="0.01" name="price_eur" value="{{ old('price_eur') }}" class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">İndirim Fiyatı (TRY)</label>
                                    <input type="number" step="0.01" name="discount_price_try" value="{{ old('discount_price_try') }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">İndirim Fiyatı (USD)</label>
                                    <input type="number" step="0.01" name="discount_price_usd" value="{{ old('discount_price_usd') }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">İndirim Fiyatı (EUR)</label>
                                    <input type="number" step="0.01" name="discount_price_eur" value="{{ old('discount_price_eur') }}" class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">İndirim Bitiş Tarihi</label>
                                    <input type="datetime-local" name="discount_expires_at" value="{{ old('discount_expires_at') }}" class="form-control" id="discountExpire">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mb-4" id="fixedSizesArea">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Sabit Ölçüler</span>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm" id="sizePackageSelect" style="min-width: 260px;">
                                    <option value="">Ölçü paketi seçin...</option>
                                    @foreach(($sizePackages ?? collect()) as $package)
                                        <option value="{{ $package->id }}">{{ $package->name }}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="applySizePackage">
                                    Paketi Uygula
                                </button>
                                <button type="button" class="btn btn-sm btn-primary" id="addSize">
                                    <i class="fas fa-plus me-1"></i> Ölçü Ekle
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="sizeContainer"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light border px-4">İptal</a>
                        <button class="btn btn-success px-4">
                            <i class="fas fa-save me-2"></i> Ürünü Kaydet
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
        const sizeContainer = document.getElementById('sizeContainer');
        const addSizeButton = document.getElementById('addSize');
        const applySizePackageButton = document.getElementById('applySizePackage');
        const sizePackageSelect = document.getElementById('sizePackageSelect');
        let sizeIndex = 0;

        @php
            $sizePackagePayload = ($sizePackages ?? collect())
                ->map(function ($package) {
                    return [
                        'id' => $package->id,
                        'name' => $package->name,
                        'items' => $package->items->map(fn($item) => [
                            'sale_type' => $item->sale_type,
                            'label' => $item->label,
                            'width_cm' => $item->width_cm,
                            'height_cm' => $item->height_cm,
                        ])->values()->all(),
                    ];
                })
                ->values()
                ->all();
        @endphp
        const sizePackages = @json($sizePackagePayload);
        const oldSizes = @json(old('sizes', []));

        function addSizeCard(size = {}) {
            const container = document.getElementById('sizeContainer');
            const saleType = size.sale_type || ((size.height_cm === null || size.height_cm === '') ? 'roll' : 'fixed');
            const html = `
                    <div class="card p-3 border mb-3 size-item">
                        <div class="row g-3">

                            <div class="col-md-2">
                                <label>Satış Tipi</label>
                                <select class="form-select size-type">
                                    <option value="fixed" ${saleType === 'fixed' ? 'selected' : ''}>Sabit</option>
                                    <option value="roll" ${saleType === 'roll' ? 'selected' : ''}>Rulo</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Etiket *</label>
                                <input type="text"
                                       name="sizes[${sizeIndex}][label]"
                                       class="form-control"
                                       placeholder="200x290 veya 200 cm Rulo"
                                       value="${size.label ?? ''}"
                                       required>
                            </div>

                            <div class="col-md-3 width-field">
                                <label>Genişlik (cm)</label>
                                <input type="number"
                                       name="sizes[${sizeIndex}][width_cm]"
                                       class="form-control"
                                       value="${size.width_cm ?? ''}"
                                       min="0">
                            </div>

                            <div class="col-md-3 height-field">
                                <label>Yükseklik (cm)</label>
                                <input type="number"
                                       name="sizes[${sizeIndex}][height_cm]"
                                       class="form-control"
                                       value="${size.height_cm ?? ''}"
                                       min="0">
                            </div>

                            <div class="col-md-1 d-flex align-items-end">
                                <button type="button"
                                        class="btn btn-outline-danger btn-sm removeSize">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                `;

            container.insertAdjacentHTML('beforeend', html);
            const card = container.lastElementChild;
            const heightField = card.querySelector('.height-field');
            const heightInput = heightField.querySelector('input');
            if (saleType === 'roll') {
                heightField.classList.add('d-none');
                heightInput.value = '';
            }
            sizeIndex++;
        }

        addSizeButton.addEventListener('click', function () {
            addSizeCard();
        });

        document.addEventListener('change', function (e) {

            if (e.target.classList.contains('size-type')) {

                const card = e.target.closest('.size-item');
                const heightField = card.querySelector('.height-field');

                if (e.target.value === 'roll') {
                    // Rulo ise yükseklik gereksiz
                    heightField.classList.add('d-none');
                    heightField.querySelector('input').value = '';
                } else {
                    heightField.classList.remove('d-none');
                }
            }

        });

        document.addEventListener('click', function (e) {
            const removeButton = e.target.closest('.removeSize');
            if (removeButton) {
                removeButton.closest('.size-item')?.remove();
            }
        });

        applySizePackageButton.addEventListener('click', function () {
            const selectedId = Number(sizePackageSelect.value);
            if (!selectedId) {
                alert('Lütfen bir ölçü paketi seçin.');
                return;
            }

            const selectedPackage = sizePackages.find(pkg => Number(pkg.id) === selectedId);
            if (!selectedPackage || !Array.isArray(selectedPackage.items) || !selectedPackage.items.length) {
                alert('Seçilen pakette ölçü bulunamadı.');
                return;
            }

            if (sizeContainer.children.length > 0) {
                const shouldReplace = confirm('Mevcut ölçüler temizlenip paket ölçüleri eklensin mi?');
                if (!shouldReplace) {
                    return;
                }
            }

            sizeContainer.innerHTML = '';
            sizeIndex = 0;
            selectedPackage.items.forEach(item => addSizeCard(item));
        });

        if (Array.isArray(oldSizes) && oldSizes.length) {
            oldSizes.forEach(item => addSizeCard(item));
        } else {
            addSizeCard();
        }

    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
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

            let tags = @json(old('tags', []));

            function renderTags() {
                container.innerHTML = "";

                tags.forEach((tag, index) => {
                    const tagEl = document.createElement("span");
                    tagEl.className = "badge bg-primary px-3 py-2";
                    tagEl.innerHTML = `
                            ${tag}
                            <button type="button"
                                    class="btn-close btn-close-white btn-sm ms-2"
                                    data-index="${index}"></button>
                            <input type="hidden" name="tags[]" value="${tag}">
                        `;
                    container.appendChild(tagEl);
                });
            }

            function addTag(value) {
                value = value.trim();

                if (value === "") return;
                if (tags.includes(value)) return;

                tags.push(value);
                renderTags();
            }

            input.addEventListener("keydown", function (e) {

                if (e.key === "Enter" || e.key === ",") {
                    e.preventDefault();

                    const values = input.value.split(",");
                    values.forEach(v => addTag(v));

                    input.value = "";
                }
            });

            container.addEventListener("click", function (e) {
                if (e.target.classList.contains("btn-close")) {
                    const index = e.target.getAttribute("data-index");
                    tags.splice(index, 1);
                    renderTags();
                }
            });

            renderTags();
        });
    </script>
@endpush
