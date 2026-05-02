<?php

namespace App\Http\Controllers\Admin\Measurement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Measurement\Roll;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class RollController extends Controller
{
    /**
     * Tek sayfa yönetimi için index.
     * - Normal GET => blade view (admin.rolls.index)
     * - AJAX (wantsJson) => paginasyonlu JSON (listeleme)
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 20);
        $query = Roll::query()->orderBy('order', 'asc')->orderBy('id', 'desc');

        if ($q = $request->query('q')) {
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%")
                    ->orWhere('label', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('width_cm', 'like', "%{$q}%");
            });
        }

        if ($request->wantsJson()) {
            return response()->json($query->paginate($perPage)->withQueryString());
        }

        return view('admin.rolls.index');
    }

    /**
     * AJAX: Tek bir roll kaydını döner (editte form doldurma için).
     */
    public function show($id)
    {
        $roll = Roll::findOrFail($id);
        return response()->json(['status' => 'ok', 'data' => $roll]);
    }

    /**
     * Yeni roll ekle (AJAX).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'nullable|string|max:191',
            'label'    => 'nullable|string|max:191',
            'width_cm' => 'required|numeric|min:0.01',
            'slug'     => 'nullable|string|max:191|unique:rolls,slug',
            'order'    => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;

        // Eğer slug verilmemişse otomatik oluştur (benzersiz)
        if (empty($data['slug'])) {
            $base = $data['name'] ?? ($data['width_cm'] . 'XRulo');
            $slug = Str::slug($base);
            $original = $slug;
            $i = 1;
            while (Roll::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        DB::beginTransaction();
        try {
            $roll = Roll::create($data);
            DB::commit();

            return response()->json([
                'status' => 'ok',
                'message' => 'Rulo başarıyla oluşturuldu.',
                'data' => $roll,
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Oluşturma sırasında hata oluştu.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Güncelle (AJAX).
     */
    public function update(Request $request, $id)
    {
        $roll = Roll::findOrFail($id);

        $data = $request->validate([
            'name'     => 'nullable|string|max:191',
            'label'    => 'nullable|string|max:191',
            'width_cm' => 'required|numeric|min:0.01',
            'slug'     => 'nullable|string|max:191|unique:rolls,slug,' . $roll->id,
            'order'    => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : (bool) $roll->is_active;

        // Eğer slug boşsa otomatik oluştur ve benzersizleştir
        if (empty($data['slug'])) {
            $base = $data['name'] ?? ($data['width_cm'] . 'XRulo');
            $slug = Str::slug($base);
            $original = $slug;
            $i = 1;
            while (Roll::withTrashed()->where('slug', $slug)->where('id', '<>', $roll->id)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        DB::beginTransaction();
        try {
            $roll->update($data);
            $roll->refresh();
            DB::commit();

            return response()->json([
                'status' => 'ok',
                'message' => 'Rulo başarıyla güncellendi.',
                'data' => $roll,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Güncelleme sırasında hata oluştu.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Soft delete (AJAX).
     */
    public function destroy($id)
    {
        $roll = Roll::findOrFail($id);

        try {
            $roll->delete();
            return response()->json([
                'status' => 'ok',
                'message' => 'Rulo başarıyla silindi.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silme sırasında hata oluştu.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function select2(Request $request)
    {
        $q = $request->query('q', null);
        $page = max(1, (int) $request->query('page', 1));
        $perPage = min(50, (int) $request->query('per_page', 20));

        $query = \App\Models\Backend\Measurement\Roll::query()->where('is_active', true);

        if ($q) {
            $query->where(function ($qr) use ($q) {
                $qr->where('name', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('width_cm', 'like', "%{$q}%");
            });
        }

        $paginator = $query->ordered()->paginate($perPage, ['*'], 'page', $page);

        $results = $paginator->getCollection()->transform(function ($r) {
            $label = $r->display_label ?? ($r->name ?? ((!empty($r->width_cm) ? rtrim(rtrim(number_format((float)$r->width_cm, 2, '.', ''), '0'), '.') . 'XRulo' : ('#' . $r->id))));

            return [
                'id' => $r->id,
                'text' => $label,
                'data' => $r->toArray(),
            ];
        })->values();

        return response()->json([
            'results' => $results,
            'pagination' => ['more' => $paginator->hasMorePages()]
        ]);
    }
}
