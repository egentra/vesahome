<?php

namespace App\Http\Controllers\Admin\Collection;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Frontend\Collections\Collection;
use App\Models\Frontend\Collections\CollectionSize;
use App\Models\Frontend\Brands\Brand;
use App\Models\Backend\Measurement\Roll;
use App\Models\Backend\Measurement\Measurement;
use App\Services\CollectionTranslationService;

class CollectionController extends Controller
{
    public function __construct(
        protected CollectionTranslationService $collectionTranslationService
    ) {}

    /**
     * Display a listing of the resource.
     * - Normal GET => blade
     * - AJAX (wantsJson) => paginated JSON with relations
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 20);
        $query = Collection::with(['brand'])->orderBy('order', 'asc');

        if ($q = $request->query('q')) {
            $adminLocale = config('locales.admin_input_locale', 'tr');
            $query->where(function ($qry) use ($q) {
                // will be overwritten below; keep signature for patch context
            });
            $query->where(function ($qry) use ($q, $adminLocale) {
                $qry->where("name->$adminLocale", 'like', "%{$q}%")
                    ->orWhere("slug->$adminLocale", 'like', "%{$q}%")
                    ->orWhere("description->$adminLocale", 'like', "%{$q}%");
            });
        }

        if ($request->wantsJson()) {
            $page = $query->paginate($perPage)->withQueryString();
            // ensure sizes not heavy here; admin UI will fetch details on edit/show
            return response()->json($page);
        }

        return view('admin.collections.index');
    }

    /**
     * Store a newly created collection (and its sizes).
     * Expects multipart/form-data for image uploads or JSON body for sizes.
     *
     * Example sizes payload:
     * "sizes": [
     *   { "type":"roll", "roll_id":1, "label":"80XRulo", "order":0, "is_active":1 },
     *   { "type":"measurement", "measurement_id":3, "order":1, "is_active":1 },
     *   { "type":"custom", "width_cm":80, "height_cm":null, "label":"80XRulo" }
     * ]
     */
    public function store(Request $request)
    {
        $rules = [
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif|max:5120',
            'allow_cutting' => 'sometimes|boolean',
            'order' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',

            // sizes array validation (nullable)
            'sizes' => 'nullable|array',
            'sizes.*.type' => 'required_with:sizes|string|in:roll,measurement,custom',
            'sizes.*.roll_id' => 'nullable|integer|exists:rolls,id',
            'sizes.*.measurement_id' => 'nullable|integer|exists:measurements,id',
            'sizes.*.width_cm' => 'nullable|numeric|min:0',
            'sizes.*.height_cm' => 'nullable|numeric|min:0',
            'sizes.*.label' => 'nullable|string|max:191',
            'sizes.*.order' => 'nullable|integer',
            'sizes.*.is_active' => 'sometimes|boolean',
        ];

        $data = $request->validate($rules);

        // normalize booleans/defaults
        $data['allow_cutting'] = isset($data['allow_cutting']) ? (bool)$data['allow_cutting'] : false;
        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : true;
        $data['order'] = $data['order'] ?? 0;

        // handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('collections', 'public');
            $data['image'] = $imagePath;
        }

        // slug generation if missing
        $localized = $this->collectionTranslationService->buildLocalizedArrays(
            $data['name'],
            $data['description'] ?? null,
            $data['slug'] ?? null,
            null
        );

        DB::beginTransaction();
        try {
            $collection = Collection::create([
                'brand_id' => $data['brand_id'],
                'name' => $localized['name'],
                'slug' => $localized['slug'],
                'description' => $localized['description'],
                'image' => $data['image'] ?? null,
                'allow_cutting' => $data['allow_cutting'],
                'order' => $data['order'],
                'is_active' => $data['is_active'],
            ]);

            // sizes
            if (!empty($data['sizes']) && is_array($data['sizes'])) {
                foreach ($data['sizes'] as $s) {
                    $this->createSizeForCollection($collection->id, $s);
                }
            }

            DB::commit();

            $collection->load(['sizes.roll','sizes.measurement','brand']);
            return response()->json(['status' => 'ok', 'message' => 'Koleksiyon oluşturuldu.', 'data' => $collection], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            // cleanup uploaded image if error
            if (!empty($imagePath) && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            return response()->json(['status' => 'error', 'message' => 'Oluşturma sırasında hata oluştu.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified collection with sizes.
     */
    public function show($id)
    {
        $collection = Collection::with(['sizes.roll','sizes.measurement','brand'])->findOrFail($id);
        return response()->json(['status' => 'ok', 'data' => $collection]);
    }

    /**
     * Update the collection and its sizes.
     *
     * Sizes handling logic:
     * - If incoming size has 'id' => update that size.
     * - Else => create a new size for this collection.
     * - After processing incoming sizes, delete any existing sizes whose id is not in incoming list.
     */
    public function update(Request $request, $id)
    {
        $collection = Collection::findOrFail($id);

        $rules = [
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif|max:5120',
            'allow_cutting' => 'sometimes|boolean',
            'order' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',

            // sizes
            'sizes' => 'nullable|array',
            'sizes.*.id' => 'nullable|integer|exists:collection_sizes,id',
            'sizes.*.type' => 'required_with:sizes|string|in:roll,measurement,custom',
            'sizes.*.roll_id' => 'nullable|integer|exists:rolls,id',
            'sizes.*.measurement_id' => 'nullable|integer|exists:measurements,id',
            'sizes.*.width_cm' => 'nullable|numeric|min:0',
            'sizes.*.height_cm' => 'nullable|numeric|min:0',
            'sizes.*.label' => 'nullable|string|max:191',
            'sizes.*.order' => 'nullable|integer',
            'sizes.*.is_active' => 'sometimes|boolean',
        ];

        $data = $request->validate($rules);

        $data['allow_cutting'] = isset($data['allow_cutting']) ? (bool)$data['allow_cutting'] : (bool)$collection->allow_cutting;
        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : (bool)$collection->is_active;
        $data['order'] = $data['order'] ?? $collection->order;

        // handle image replacement
        $newImagePath = null;
        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('collections', 'public');
            $data['image'] = $newImagePath;
        }

        $localized = $this->collectionTranslationService->buildLocalizedArrays(
            $data['name'],
            $data['description'] ?? null,
            $data['slug'] ?? null,
            $collection->id
        );

        DB::beginTransaction();
        try {
            $collection->update([
                'brand_id' => $data['brand_id'],
                'name' => $localized['name'],
                'slug' => $localized['slug'],
                'description' => $localized['description'],
                'image' => $data['image'] ?? $collection->image,
                'allow_cutting' => $data['allow_cutting'],
                'order' => $data['order'],
                'is_active' => $data['is_active'],
            ]);

            // sizes processing
            $incomingIds = [];
            if (!empty($data['sizes']) && is_array($data['sizes'])) {
                foreach ($data['sizes'] as $s) {
                    if (!empty($s['id'])) {
                        // update existing
                        $size = CollectionSize::where('collection_id', $collection->id)->where('id', $s['id'])->first();
                        if ($size) {
                            $size->update([
                                'type' => $s['type'],
                                'roll_id' => $s['type'] === 'roll' ? ($s['roll_id'] ?? null) : null,
                                'measurement_id' => $s['type'] === 'measurement' ? ($s['measurement_id'] ?? null) : null,
                                'width_cm' => $s['type'] === 'custom' ? ($s['width_cm'] ?? null) : null,
                                'height_cm' => $s['type'] === 'custom' ? ($s['height_cm'] ?? null) : null,
                                'label' => $s['label'] ?? null,
                                'order' => $s['order'] ?? 0,
                                'is_active' => isset($s['is_active']) ? (bool)$s['is_active'] : true,
                            ]);
                            $incomingIds[] = $size->id;
                        }
                    } else {
                        // create new
                        $new = $this->createSizeForCollection($collection->id, $s);
                        if ($new) $incomingIds[] = $new->id;
                    }
                }
            }

            // delete sizes not in incoming (soft delete)
            if (!empty($incomingIds)) {
                CollectionSize::where('collection_id', $collection->id)
                    ->whereNotIn('id', $incomingIds)
                    ->delete();
            } else {
                // if incoming empty -> delete all sizes
                CollectionSize::where('collection_id', $collection->id)->delete();
            }

            // delete old image if replaced
            if ($newImagePath && !empty($collection->getOriginal('image')) && Storage::disk('public')->exists($collection->getOriginal('image'))) {
                try {
                    Storage::disk('public')->delete($collection->getOriginal('image'));
                } catch (\Throwable $e) {
                    // ignore
                }
            }

            $collection->refresh()->load(['sizes.roll','sizes.measurement','brand']);
            DB::commit();

            return response()->json(['status'=>'ok','message'=>'Koleksiyon güncellendi.','data'=>$collection]);
        } catch (\Throwable $e) {
            DB::rollBack();
            if (!empty($newImagePath) && Storage::disk('public')->exists($newImagePath)) {
                Storage::disk('public')->delete($newImagePath);
            }
            return response()->json(['status'=>'error','message'=>'Güncelleme sırasında hata oluştu.','error'=>$e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified collection (soft delete).
     */
    public function destroy($id)
    {
        $collection = Collection::findOrFail($id);

        try {
            $collection->delete();
            return response()->json(['status'=>'ok','message'=>'Koleksiyon silindi.']);
        } catch (\Throwable $e) {
            return response()->json(['status'=>'error','message'=>'Silme sırasında hata oluştu.','error'=>$e->getMessage()], 500);
        }
    }

    /**
     * Helper: create a CollectionSize for a collection from an input array.
     * Returns the created CollectionSize model.
     */
    protected function createSizeForCollection(int $collectionId, array $s): ?CollectionSize
    {
        $type = $s['type'] ?? 'custom';
        $payload = [
            'collection_id' => $collectionId,
            'type' => $type,
            'roll_id' => $type === 'roll' ? ($s['roll_id'] ?? null) : null,
            'measurement_id' => $type === 'measurement' ? ($s['measurement_id'] ?? null) : null,
            'width_cm' => $type === 'custom' ? ($s['width_cm'] ?? null) : null,
            'height_cm' => $type === 'custom' ? ($s['height_cm'] ?? null) : null,
            'label' => $s['label'] ?? null,
            'order' => $s['order'] ?? 0,
            'is_active' => isset($s['is_active']) ? (bool)$s['is_active'] : true,
        ];

        return CollectionSize::create($payload);
    }
}
