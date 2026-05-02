<?php

namespace App\Http\Controllers\Admin\Measurement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Measurement\Measurement;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class MeasurementController extends Controller
{
    /**
     * Tek sayfa yönetimi için index:
     * - Normal GET: blade view döner.
     * - AJAX GET (wantsJson): paginasyonlu JSON döner (listeleme için).
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 20);
        $query = Measurement::query()->orderBy('order', 'asc')->orderBy('id', 'desc');

        if ($q = $request->query('q')) {
            $query->where(function ($qr) use ($q) {
                $qr->where('name', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('width_cm', 'like', "%{$q}%")
                    ->orWhere('height_cm', 'like', "%{$q}%");
            });
        }

        if ($request->wantsJson()) {
            $data = $query->paginate($perPage)->withQueryString();
            return response()->json($data);
        }

        // Tek sayfa blade: index view içinde list, create/edit form ve JS fetch kullanacak
        return view('admin.measurements.index');
    }

    /**
     * AJAX: Tek bir ölçüyü getir (edit modal doldurma vb.)
     */
    public function show($id)
    {
        $measurement = Measurement::findOrFail($id);
        return response()->json(['status' => 'ok', 'data' => $measurement]);
    }

    /**
     * Tek sayfa için create veya update işlemini ayrı endpointlerde bırakıyoruz.
     * store: yeni ölçü oluşturur.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'nullable|string|max:191',
            'width_cm'  => 'required|numeric|min:0.01',
            'height_cm' => 'required|numeric|min:0.01',
            'slug'      => 'nullable|string|max:191|unique:measurements,slug',
            'order'     => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;

        // Auto-generate slug if missing
        if (empty($data['slug'])) {
            $base = $data['name'] ?? ($data['width_cm'] . 'x' . $data['height_cm']);
            $slug = Str::slug($base);
            $original = $slug;
            $i = 1;
            while (Measurement::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        DB::beginTransaction();
        try {
            $measurement = Measurement::create($data);
            DB::commit();

            return response()->json([
                'status' => 'ok',
                'message' => 'Ölçü başarıyla oluşturuldu.',
                'data' => $measurement,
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
     * Güncelleme (AJAX)
     */
    public function update(Request $request, $id)
    {
        $measurement = Measurement::findOrFail($id);

        $data = $request->validate([
            'name'      => 'nullable|string|max:191',
            'width_cm'  => 'required|numeric|min:0.01',
            'height_cm' => 'required|numeric|min:0.01',
            'slug'      => 'nullable|string|max:191|unique:measurements,slug,' . $measurement->id,
            'order'     => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : (bool) $measurement->is_active;

        // Ensure slug uniqueness if empty -> generate
        if (empty($data['slug'])) {
            $base = $data['name'] ?? ($data['width_cm'] . 'x' . $data['height_cm']);
            $slug = Str::slug($base);
            $original = $slug;
            $i = 1;
            while (Measurement::withTrashed()->where('slug', $slug)->where('id', '<>', $measurement->id)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        DB::beginTransaction();
        try {
            $measurement->update($data);
            $measurement->refresh();
            DB::commit();

            return response()->json([
                'status' => 'ok',
                'message' => 'Ölçü başarıyla güncellendi.',
                'data' => $measurement,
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
     * Sil (soft delete) - AJAX
     */
    public function destroy($id)
    {
        $measurement = Measurement::findOrFail($id);

        try {
            $measurement->delete();
            return response()->json([
                'status' => 'ok',
                'message' => 'Ölçü başarıyla silindi.',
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
        $type = $request->query('type', null); // optional: 'fixed' veya 'cut'
        $page = max(1, (int) $request->query('page', 1));
        $perPage = min(50, (int) $request->query('per_page', 20));

        $query = Measurement::query()->where('is_active', true);

        if ($type) {
            $query->where('type', $type);
        }

        if ($q) {
            $query->where(function ($qr) use ($q) {
                $qr->where('name', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhereRaw("CONCAT(width_cm, 'x', IFNULL(height_cm,'')) LIKE ?", ["%{$q}%"]);
            });
        }

        $paginator = $query->ordered()->paginate($perPage, ['*'], 'page', $page);

        $results = $paginator->getCollection()->transform(function ($m) {
            $label = $m->display_label ?? ($m->name ?? (
                (!empty($m->width_cm) ? (rtrim(rtrim(number_format((float)$m->width_cm, 2, '.', ''), '0'), '.') . ($m->height_cm ? " x {$m->height_cm} cm" : 'XRulo')) : ('#' . $m->id))
            ));

            return [
                'id' => $m->id,
                'text' => $label,
                'data' => $m->toArray(),
            ];
        })->values();

        return response()->json([
            'results' => $results,
            'pagination' => ['more' => $paginator->hasMorePages()]
        ]);
    }

    /**
     * (Opsiyonel) Bulk silme veya toplu güncelleme endpoint'i istersen ekleyebilirim.
     */
}
