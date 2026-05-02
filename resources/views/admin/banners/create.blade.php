@extends('admin.layout')

@section('title', 'Yeni Banner')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="fw-bold">Yeni Banner</h3>

            <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Geri
            </a>

        </div>


        @if($errors->any())

            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        @endif

        <div class="text-muted small mb-3">
            Görsel formatı: PNG / WebP (max 2 MB). Metinler TR girilir, sistem diğer dillere uygular.
        </div>

        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">

            @csrf


            <div class="card mb-4">

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label">Sıra</label>
                            <input type="number" name="sort_order" value="0" class="form-control">
                        </div>


                        <div class="col-md-3">
                            <label class="form-label">Tema Rengi</label>
                            <input type="color" name="theme_color" value="{{ old('theme_color', '#BB976D') }}"
                                class="form-control form-control-color">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Banner Görseli * (PNG / WebP / JPG)</label>
                            <input type="file" name="banner_image" accept=".png,.webp,.jpg,.jpeg,image/png,image/webp,image/jpeg"
                                class="form-control">
                        </div>


                        <div class="col-md-12 form-check mt-2">

                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input"
                                @checked((string) old('is_active', '1') === '1')>

                            <label class="form-check-label" for="is_active">
                                Aktif
                            </label>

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
                            <input type="text" name="title" value="{{ old('title') }}" class="form-control" required
                                placeholder="Örn. Yeni koleksiyonu keşfedin">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Buton yazısı</label>
                            <input type="text" name="button_text" value="{{ old('button_text', 'Şimdi Al') }}"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Buton linki</label>
                            <div class="row g-2">
                                <div class="col-12">
                                    <select class="form-select" name="button_link_route" id="button_link_route">
                                        <option value="">Route seç (önerilen)</option>
                                        @foreach(($namedRoutes ?? []) as $r)
                                            <option value="{{ $r }}" @selected(old('button_link_route') === $r)>{{ $r }}</option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">
                                        Route seçersen sistem otomatik doğru URL üretir. İstersen aşağıya manuel URL girebilirsin.
                                    </div>
                                </div>
                                <div class="col-12">
                                    <input type="text"
                                           name="button_link"
                                           value="{{ old('button_link') }}"
                                           class="form-control"
                                           placeholder="/shop veya https://... (opsiyonel)">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Açıklama</label>
                            <textarea name="description" rows="4" class="form-control" placeholder="Kısa tanıtım metni">{{ old('description') }}</textarea>
                        </div>

                    </div>

                </div>

            </div>



            <div class="text-end mt-4">

                <button class="btn btn-success">
                    <i class="fa fa-save"></i> Kaydet
                </button>

            </div>


        </form>


    </div>

@endsection
