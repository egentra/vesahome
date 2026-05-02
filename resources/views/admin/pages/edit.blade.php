@extends('admin.layout')

@section('title', 'Sayfa Düzenle')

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

        $heroTitle = $firstVal(is_array($page->hero_title) ? $page->hero_title : null, (string) $adminTl);
        $heroBc = $firstVal(is_array($page->hero_breadcrumb) ? $page->hero_breadcrumb : null, (string) $adminTl);
        $storyTitle = $firstVal(is_array($page->story_title) ? $page->story_title : null, (string) $adminTl);
        $storyBody = $firstVal(is_array($page->story_body) ? $page->story_body : null, (string) $adminTl);
        $whyTitle = $firstVal(is_array($page->why_title) ? $page->why_title : null, (string) $adminTl);
        $whyText = $firstVal(is_array($page->why_text) ? $page->why_text : null, (string) $adminTl);
        $trustedTitle = $firstVal(is_array($page->trusted_title) ? $page->trusted_title : null, (string) $adminTl);
        $trustedText = $firstVal(is_array($page->trusted_text) ? $page->trusted_text : null, (string) $adminTl);

        $sliderImages = is_array($page->slider_images) ? $page->slider_images : [];
    @endphp

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Sayfa Düzenle: <code>{{ $page->key }}</code></h3>
                <div class="text-muted small">İçerikleri sadece <strong>Türkçe</strong> girin; kaydettiğinizde sistem diğer tüm dillere otomatik çeviri yapar.</div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left"></i> Geri
                </a>
                <form action="{{ route('admin.pages.translate', $page) }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-primary" type="submit">
                        Çevirileri oluştur
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card mb-4">
                <div class="card-header">Genel</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Şablon</label>
                            <input type="text" name="template" value="{{ old('template', $page->template) }}" class="form-control" placeholder="about">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                                    @checked((string) old('is_active', $page->is_active ? '1' : '0') === '1')>
                                <label class="form-check-label" for="isActive">Aktif</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Hero Görseli (yükle)</label>
                            <input type="file" name="hero_image" class="form-control" accept="image/*">
                            @if($page->hero_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $page->hero_image) }}" alt="" style="max-width:220px;max-height:120px;object-fit:cover;border-radius:6px;">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Hero / Üst Alan</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Hero Başlık</label>
                            <input type="text" name="hero_title" value="{{ old('hero_title', $heroTitle) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Breadcrumb Metni</label>
                            <input type="text" name="hero_breadcrumb" value="{{ old('hero_breadcrumb', $heroBc) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Story</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Başlık</label>
                            <input type="text" name="story_title" value="{{ old('story_title', $storyTitle) }}" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">İçerik (HTML olabilir)</label>
                            <textarea name="story_body" rows="6" class="form-control">{{ old('story_body', $storyBody) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Neden Biz</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Başlık</label>
                            <input type="text" name="why_title" value="{{ old('why_title', $whyTitle) }}" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Metin</label>
                            <textarea name="why_text" rows="3" class="form-control">{{ old('why_text', $whyText) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Trusted Partner</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Başlık</label>
                            <input type="text" name="trusted_title" value="{{ old('trusted_title', $trustedTitle) }}" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Metin</label>
                            <textarea name="trusted_text" rows="3" class="form-control">{{ old('trusted_text', $trustedText) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Medya</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Slider Görselleri (çoklu yükle)</label>
                            <input type="file" name="slider_images[]" class="form-control" accept="image/*" multiple>
                            @if(count($sliderImages))
                                <div class="mt-2 d-flex flex-wrap gap-2">
                                    @foreach($sliderImages as $img)
                                        <img src="{{ asset('storage/' . $img) }}" alt="" style="width:110px;height:70px;object-fit:cover;border-radius:6px;">
                                    @endforeach
                                </div>
                                <div class="form-text">Yeni görsel yüklerseniz slider listesi yeni yüklenenlerle değiştirilir.</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Video arkaplan görseli (yükle)</label>
                            <input type="file" name="video_bg_image" class="form-control" accept="image/*">
                            @if($page->video_bg_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $page->video_bg_image) }}" alt="" style="max-width:220px;max-height:120px;object-fit:cover;border-radius:6px;">
                                </div>
                            @endif

                            <label class="form-label mt-3">Video URL</label>
                            <input type="text" name="video_url" value="{{ old('video_url', $page->video_url) }}" class="form-control"
                                placeholder="https://vimeo.com/...">
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button class="btn btn-success" type="submit">
                    <i class="fa fa-save"></i> Güncelle
                </button>
            </div>

        </form>

    </div>

@endsection

