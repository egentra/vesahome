<?php

namespace App\Http\Controllers\Admin\Banners;

use App\Http\Controllers\Controller;
use App\Models\BannerSlider;
use App\Services\BannerRasterStorage;
use App\Services\BannerTranslationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

class BannerSliderController extends Controller
{
    public function __construct(
        protected BannerRasterStorage $bannerRasterStorage,
        protected BannerTranslationService $bannerTranslationService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $banners = BannerSlider::ordered()->get();

        return view('admin.banners.index', compact('banners'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $namedRoutes = collect(Route::getRoutes())
            ->map(fn ($r) => $r->getName())
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('admin.banners.create', compact('namedRoutes'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {

        $request->validate([
            'banner_image' => 'required|file|mimes:png,webp,jpg,jpeg|max:2048',
            'theme_color' => ['nullable', 'regex:/^#([0-9a-fA-F]{6})$/'],
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'title' => 'required|string|max:500',
            'description' => 'nullable|string|max:8000',
            'button_text' => 'nullable|string|max:200',
            'button_link' => 'nullable|string|max:2000',
            'button_link_route' => 'nullable|string|max:200',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload Images
        |--------------------------------------------------------------------------
        */

        $bannerImage = $this->bannerRasterStorage->store($request->file('banner_image'), 'banner_image');

        $buttonLinkRaw = $request->input('button_link_route') ?: $request->input('button_link');

        $textFields = [
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'button_text' => $request->input('button_text'),
        ];

        $urlFields = [
            'button_link' => $buttonLinkRaw,
        ];

        $localized = $this->bannerTranslationService->buildLocalizedArrays($textFields, $urlFields);

        /*
        |--------------------------------------------------------------------------
        | Price Array
        |--------------------------------------------------------------------------
        */

        BannerSlider::create([
            'banner_image' => $bannerImage,

            'title' => $localized['title'],
            'description' => $localized['description'],

            'button_text' => $localized['button_text'],
            'button_link' => $localized['button_link'],

            'theme_color' => $request->theme_color,

            'sort_order' => $request->sort_order ?? 0,

            'is_active' => (string) $request->input('is_active') === '1',

        ]);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner oluşturuldu. Türkçe metinler çeviri motoru ile tüm dillere uygulandı.');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(BannerSlider $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, BannerSlider $banner)
    {

        $request->validate([
            'banner_image' => 'nullable|file|mimes:png,webp,jpg,jpeg|max:2048',
            'theme_color' => ['nullable', 'regex:/^#([0-9a-fA-F]{6})$/'],
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'title' => 'required|string|max:500',
            'description' => 'nullable|string|max:8000',
            'button_text' => 'nullable|string|max:200',
            'button_link' => 'nullable|string|max:2000',
            'button_link_route' => 'nullable|string|max:200',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload Images
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('banner_image')) {

            if ($banner->banner_image) {
                Storage::disk('public')->delete($banner->banner_image);
            }

            $banner->banner_image = $this->bannerRasterStorage->store(
                $request->file('banner_image'),
                'banner_image'
            );
        }

        $buttonLinkRaw = $request->input('button_link_route') ?: $request->input('button_link');

        $textFields = [
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'button_text' => $request->input('button_text'),
        ];

        $urlFields = [
            'button_link' => $buttonLinkRaw,
        ];

        $localized = $this->bannerTranslationService->buildLocalizedArrays($textFields, $urlFields);

        /*
        |--------------------------------------------------------------------------
        | Price
        |--------------------------------------------------------------------------
        */

        $banner->update([
            'title' => $localized['title'],
            'description' => $localized['description'],

            'button_text' => $localized['button_text'],
            'button_link' => $localized['button_link'],

            'theme_color' => $request->theme_color,

            'sort_order' => $request->sort_order ?? 0,

            'is_active' => (string) $request->input('is_active') === '1',

            'banner_image' => $banner->banner_image,

        ]);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner güncellendi. Türkçe metinler çeviri motoru ile tüm dillere uygulandı.');
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(BannerSlider $banner)
    {

        if ($banner->banner_image) {
            Storage::disk('public')->delete($banner->banner_image);
        }

        if ($banner->season_image) {
            Storage::disk('public')->delete($banner->season_image);
        }

        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner silindi');
    }
}
