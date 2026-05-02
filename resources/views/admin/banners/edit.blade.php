@extends('admin.layout')

@section('title', 'Banner Düzenle')

@section('content')

    @php
        $adminTl = config('locales.admin_input_locale', 'tr');
        $firstVal = function (?array $arr, string $key): string {
            if (! is_array($arr)) {
                return '';
            }
            $v = $arr[$key] ?? '';
            if ($v !== null && $v !== '') {
                return (string) $v;
            }
            foreach ($arr as $item) {
                if ($item !== null && $item !== '') {
                    return (string) $item;
                }
            }

            return '';
        };
        $tTitle = $firstVal(is_array($banner->title) ? $banner->title : null, $adminTl);
        $tDesc = $firstVal(is_array($banner->description) ? $banner->description : null, $adminTl);
        $tBtn = $firstVal(is_array($banner->button_text) ? $banner->button_text : null, $adminTl);
        $tBl = $firstVal(is_array($banner->button_link) ? $banner->button_link : null, $adminTl);
        $tPn = $firstVal(is_array($banner->product_name) ? $banner->product_name : null, $adminTl);
        $tPl = $firstVal(is_array($banner->product_link) ? $banner->product_link : null, $adminTl);
        $tDl = $firstVal(is_array($banner->discount_label) ? $banner->discount_label : null, $adminTl);
    @endphp

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="fw-bold">Banner Düzenle</h3>

            <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Geri
            </a>

        </div>


        @if ($errors->any())

            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        @endif

        <div class="alert alert-info small mb-4">
            Banner ve season görselleri yalnızca <strong>PNG</strong> veya <strong>WebP</strong> kabul edilir (şeffaflık korunur);
            en fazla <strong>2 MB</strong>, en fazla <strong>4096 px</strong> kenar. Dosya içeriği sunucuda tekrar doğrulanır.
        </div>

        <div class="alert alert-secondary small mb-4 border-0">
            Metinleri <strong>sadece Türkçe</strong> düzenleyin; kaydettiğinizde çeviri motoru diğer dilleri günceller.
        </div>

        <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')


            <div class="card mb-4">

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label">Yıl</label>
                            <input type="text" name="year" value="{{ old('year', $banner->year) }}" class="form-control"
                                placeholder="2025">
                        </div>


                        <div class="col-md-3">
                            <label class="form-label">İndirim (%)</label>
                            <input type="number" name="discount_percent"
                                value="{{ old('discount_percent', $banner->discount_percent) }}" class="form-control">
                        </div>


                        <div class="col-md-3">
                            <label class="form-label">Sıra</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}"
                                class="form-control">
                        </div>


                        <div class="col-md-3">
                            <label class="form-label">Tema Rengi</label>
                            <input type="color" name="theme_color"
                                value="{{ old('theme_color', $banner->theme_color ?: '#BB976D') }}"
                                class="form-control form-control-color">
                        </div>


                        <div class="col-md-6">
                            <label class="form-label">Banner Görseli (PNG / WebP, boş bırakılırsa mevcut kalır)</label>
                            <input type="file" name="banner_image" accept=".png,.webp,image/png,image/webp"
                                class="form-control">
                            @if ($banner->banner_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $banner->banner_image) }}" alt=""
                                        style="max-width:220px;max-height:120px;object-fit:contain;border-radius:6px;">
                                </div>
                            @endif
                        </div>


                        <div class="col-md-6">
                            <label class="form-label">Season Görseli (PNG / WebP)</label>
                            <input type="file" name="season_image" accept=".png,.webp,image/png,image/webp"
                                class="form-control">
                            @if ($banner->season_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $banner->season_image) }}" alt=""
                                        style="max-width:220px;max-height:120px;object-fit:contain;border-radius:6px;">
                                </div>
                            @endif
                        </div>


                        <div class="col-md-12 form-check mt-2">

                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input"
                                @checked((string) old('is_active', $banner->is_active ? '1' : '0') === '1')>

                            <label class="form-check-label" for="is_active">
                                Aktif
                            </label>

                        </div>

                    </div>

                </div>

            </div>



            <div class="card mb-4">

                <div class="card-header">
                    Fiyatlar
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">TRY</label>
                            <input type="number" step="0.01" name="price_try"
                                value="{{ old('price_try', $banner->price['try'] ?? '') }}" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">EUR</label>
                            <input type="number" step="0.01" name="price_eur"
                                value="{{ old('price_eur', $banner->price['eur'] ?? '') }}" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">USD</label>
                            <input type="number" step="0.01" name="price_usd"
                                value="{{ old('price_usd', $banner->price['usd'] ?? '') }}" class="form-control">
                        </div>

                    </div>

                </div>

            </div>



            <div class="card">

                <div class="card-header">
                    Metinler (Türkçe)
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label">Başlık <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $tTitle) }}" class="form-control"
                                required placeholder="Başlık">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Ürün adı</label>
                            <input type="text" name="product_name" value="{{ old('product_name', $tPn) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Buton yazısı</label>
                            <input type="text" name="button_text" value="{{ old('button_text', $tBtn) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Buton linki</label>
                            <input type="text" name="button_link" value="{{ old('button_link', $tBl) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Hızlı satın al linki</label>
                            <input type="text" name="product_link" value="{{ old('product_link', $tPl) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">İndirim etiketi</label>
                            <input type="text" name="discount_label" value="{{ old('discount_label', $tDl) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Açıklama</label>
                            <textarea name="description" rows="4" class="form-control">{{ old('description', $tDesc) }}</textarea>
                        </div>

                    </div>

                </div>

            </div>



            <div class="text-end mt-4">

                <button class="btn btn-success">
                    <i class="fa fa-save"></i> Güncelle
                </button>

            </div>


        </form>


    </div>

@endsection
