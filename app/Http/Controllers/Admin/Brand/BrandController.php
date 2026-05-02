<?php

namespace App\Http\Controllers\Admin\Brand;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Frontend\Brands\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    /**
     * Index: blade view veya JSON (AJAX) paginasyon
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 20);
        $query = Brand::query()->orderBy('order', 'asc')->orderBy('name', 'asc');

        if ($q = $request->query('q')) {
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%")
                    ->orWhere('label', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('origin', 'like', "%{$q}%");
            });
        }

        if ($request->wantsJson()) {
            return response()->json($query->paginate($perPage)->withQueryString());
        }

        // Normal GET -> blade
        return view('admin.brands.index');
    }

    /**
     * Show single brand (JSON)
     */
    public function show($id)
    {
        $brand = Brand::findOrFail($id);
        return response()->json(['status' => 'ok', 'data' => $brand]);
    }

    /**
     * Store new brand (supports file upload for 'logo' via multipart/form-data or 'logo' string path)
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:191',
            'label' => 'nullable|string|max:191',
            'logo' => 'nullable', // if file, validate below
            'origin' => 'nullable|string|max:191',
            'origin_country_code' => 'nullable|string|size:2',
            'slug' => 'nullable|string|max:191|unique:brands,slug',
            'order' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ];

        // If incoming contains file logo, validate as image
        if ($request->hasFile('logo')) {
            $rules['logo'] = 'image|mimes:jpg,jpeg,png,svg,gif,webp|max:4096';
        }

        $data = $request->validate($rules);
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;

        // Normalize inputs (avoid accidental quoted strings like: "Calvin Klein")
        foreach (['name', 'label', 'slug', 'origin'] as $k) {
            if (isset($data[$k]) && is_string($data[$k])) {
                $data[$k] = trim($data[$k]);
                $data[$k] = preg_replace('/^([\'"])(.*)\\1$/u', '$2', $data[$k]) ?? $data[$k];
            }
        }

        // Handle logo upload (file) or accept string path
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('brands', 'public');
            $data['logo'] = $path;
        } else {
            // if 'logo' provided as string (e.g. external URL or existing path) leave as-is or null
            if (isset($data['logo']) && ! $data['logo']) {
                unset($data['logo']);
            }
        }

        // Generate slug if missing and ensure unique
        if (empty($data['slug'])) {
            $base = $data['name'] ?? 'brand';
            $slug = Str::slug($base) ?: 'brand';
            $original = $slug;
            $i = 1;
            while (Brand::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        DB::beginTransaction();
        try {
            $brand = Brand::create($data);
            DB::commit();

            return response()->json([
                'status' => 'ok',
                'message' => 'Marka başarıyla oluşturuldu.',
                'data' => $brand,
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();

            // If we uploaded a file but rolled back, optionally delete it to avoid orphan
            if (!empty($path) && isset($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Oluşturma sırasında hata oluştu.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update existing brand (supports replacing logo file)
     */
    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191',
            'label' => 'nullable|string|max:191',
            'logo' => 'nullable',
            'origin' => 'nullable|string|max:191',
            'origin_country_code' => 'nullable|string|size:2',
            'slug' => 'nullable|string|max:191|unique:brands,slug,' . $brand->id,
            'order' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ];

        if ($request->hasFile('logo')) {
            $rules['logo'] = 'image|mimes:jpg,jpeg,png,svg,gif,webp|max:4096';
        }

        $data = $request->validate($rules);
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : (bool) $brand->is_active;

        // Normalize inputs (avoid accidental quoted strings like: "Calvin Klein")
        foreach (['name', 'label', 'slug', 'origin'] as $k) {
            if (isset($data[$k]) && is_string($data[$k])) {
                $data[$k] = trim($data[$k]);
                $data[$k] = preg_replace('/^([\'"])(.*)\\1$/u', '$2', $data[$k]) ?? $data[$k];
            }
        }

        // Handle logo replacement
        $newPath = null;
        if ($request->hasFile('logo')) {
            $newPath = $request->file('logo')->store('brands', 'public');
            $data['logo'] = $newPath;
        } else {
            // if explicit logo null provided, keep existing (unless you want to allow clearing)
            if (array_key_exists('logo', $data) && $data['logo'] === null) {
                unset($data['logo']);
            }
        }

        // Ensure slug exists and is unique
        if (empty($data['slug'])) {
            $base = $data['name'] ?? $brand->name ?? 'brand';
            $slug = Str::slug($base) ?: 'brand';
            $original = $slug;
            $i = 1;
            while (Brand::withTrashed()->where('slug', $slug)->where('id', '<>', $brand->id)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        DB::beginTransaction();
        try {
            $brand->update($data);

            // If replaced logo, delete old file (best-effort)
            if ($newPath && !empty($brand->getOriginal('logo'))) {
                try {
                    $old = $brand->getOriginal('logo');
                    if (Storage::disk('public')->exists($old)) {
                        Storage::disk('public')->delete($old);
                    }
                } catch (\Throwable $e) {
                    // ignore deletion error
                }
            }

            $brand->refresh();
            DB::commit();

            return response()->json([
                'status' => 'ok',
                'message' => 'Marka başarıyla güncellendi.',
                'data' => $brand,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            // cleanup new upload if exists
            if ($newPath && Storage::disk('public')->exists($newPath)) {
                Storage::disk('public')->delete($newPath);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Güncelleme sırasında hata oluştu.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Soft-delete brand
     */
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);

        try {
            $brand->delete();
            return response()->json([
                'status' => 'ok',
                'message' => 'Marka silindi.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silme sırasında hata oluştu.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
