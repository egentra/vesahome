<?php

namespace App\Http\Controllers\Admin\HaliModelleri;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Frontend\HaliModelleri\HaliModel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Services\CategoryTranslationService;


class HaliModelController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $categories = HaliModel::with('parent')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $parents = HaliModel::orderBy('order')->get();

        return view('admin.categories.create', compact('parents'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, CategoryTranslationService $translationService)
    {

        $locales = config('locales.supported');

        $rules = [
            'parent_id' => ['nullable', 'exists:categories,id'],
            'type' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],

            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ];

        foreach ($locales as $locale) {

            $rules["name.$locale"] = ['nullable', 'string', 'max:255'];
            $rules["description.$locale"] = ['nullable', 'string'];

            $rules["seo_title.$locale"] = ['nullable', 'string'];
            $rules["seo_description.$locale"] = ['nullable', 'string'];
            $rules["seo_keywords.$locale"] = ['nullable', 'string'];
        }

        $data = $request->validate($rules);

        /*
    |--------------------------------------------------------------------------
    | SLUG ÜRET (TR)
    |--------------------------------------------------------------------------
    */

        $slug = [];

        if (!empty($data['name']['tr'])) {

            $slug['tr'] = Str::slug($data['name']['tr']);

            $exists = HaliModel::where('slug->tr', $slug['tr'])->exists();

            if ($exists) {

                return back()
                    ->withErrors([
                        'name.tr' => 'Bu kategori adı zaten kullanılıyor. Lütfen farklı bir isim girin.'
                    ])
                    ->withInput();
            }
        }

        /*
    |--------------------------------------------------------------------------
    | IMAGE UPLOAD
    |--------------------------------------------------------------------------
    */

        $bannerImage = null;
        $thumbnail   = null;

        if ($request->hasFile('banner_image')) {

            $bannerImage = $request->file('banner_image')
                ->store('categories/banner', 'public');
        }

        if ($request->hasFile('thumbnail')) {

            $thumbnail = $request->file('thumbnail')
                ->store('categories/thumb', 'public');
        }

        /*
    |--------------------------------------------------------------------------
    | KATEGORİYİ KAYDET
    |--------------------------------------------------------------------------
    */

        $category = HaliModel::create([
            'parent_id' => $data['parent_id'] ?? null,
            'name' => $data['name'] ?? [],
            'description' => $data['description'] ?? [],
            'seo_title' => $data['seo_title'] ?? [],
            'seo_description' => $data['seo_description'] ?? [],
            'seo_keywords' => $data['seo_keywords'] ?? [],
            'type' => $data['type'] ?? null,
            'order' => $data['order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
            'slug' => $slug,
            'banner_image' => $bannerImage,
            'thumbnail' => $thumbnail,
        ]);

        /*
    |--------------------------------------------------------------------------
    | OTOMATİK ÇEVİRİ
    |--------------------------------------------------------------------------
    */

        $translationService->translate($category);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori oluşturuldu');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(HaliModel $category)
    {

        $parents = HaliModel::where('id', '!=', $category->id)
            ->orderBy('order')
            ->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, HaliModel $category)
    {

        $locales = config('locales.supported');

        $rules = [
            'parent_id' => ['nullable', 'exists:categories,id'],
            'type' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];

        foreach ($locales as $locale) {

            $rules["name.$locale"] = ['nullable', 'string', 'max:255'];
            $rules["description.$locale"] = ['nullable', 'string'];

            $rules["seo_title.$locale"] = ['nullable', 'string'];
            $rules["seo_description.$locale"] = ['nullable', 'string'];
            $rules["seo_keywords.$locale"] = ['nullable', 'string'];
        }

        $data = $request->validate($rules);

        $category->update([
            'parent_id' => $data['parent_id'] ?? null,
            'name' => $data['name'] ?? [],
            'description' => $data['description'] ?? [],
            'seo_title' => $data['seo_title'] ?? [],
            'seo_description' => $data['seo_description'] ?? [],
            'seo_keywords' => $data['seo_keywords'] ?? [],
            'type' => $data['type'] ?? null,
            'order' => $data['order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori güncellendi');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(HaliModel $category)
    {

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori silindi');
    }
}
