<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SizePackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SizePackageController extends Controller
{
    public function index()
    {
        $packages = SizePackage::withCount('items')->latest()->paginate(20);
        return view('admin.size-packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.size-packages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.sale_type' => 'required|in:fixed,roll',
            'items.*.label' => 'required|string|max:255',
            'items.*.width_cm' => 'nullable|integer|min:1',
            'items.*.height_cm' => 'nullable|integer|min:1',
        ]);

        DB::transaction(function () use ($data, $request) {
            $package = SizePackage::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            foreach ($data['items'] as $index => $item) {
                $isRoll = ($item['sale_type'] ?? 'fixed') === 'roll';
                $package->items()->create([
                    'sale_type' => $item['sale_type'],
                    'label' => $item['label'],
                    'width_cm' => $item['width_cm'] ?? null,
                    'height_cm' => $isRoll ? null : ($item['height_cm'] ?? null),
                    'sort_order' => $index,
                ]);
            }
        });

        return redirect()->route('admin.size-packages.index')->with('success', 'Ölçü paketi oluşturuldu.');
    }

    public function edit(SizePackage $size_package)
    {
        $size_package->load('items');
        return view('admin.size-packages.edit', ['package' => $size_package]);
    }

    public function update(Request $request, SizePackage $size_package)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.sale_type' => 'required|in:fixed,roll',
            'items.*.label' => 'required|string|max:255',
            'items.*.width_cm' => 'nullable|integer|min:1',
            'items.*.height_cm' => 'nullable|integer|min:1',
        ]);

        DB::transaction(function () use ($size_package, $data, $request) {
            $size_package->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $size_package->items()->delete();

            foreach ($data['items'] as $index => $item) {
                $isRoll = ($item['sale_type'] ?? 'fixed') === 'roll';
                $size_package->items()->create([
                    'sale_type' => $item['sale_type'],
                    'label' => $item['label'],
                    'width_cm' => $item['width_cm'] ?? null,
                    'height_cm' => $isRoll ? null : ($item['height_cm'] ?? null),
                    'sort_order' => $index,
                ]);
            }
        });

        return redirect()->route('admin.size-packages.index')->with('success', 'Ölçü paketi güncellendi.');
    }

    public function destroy(SizePackage $size_package)
    {
        $size_package->delete();
        return redirect()->route('admin.size-packages.index')->with('success', 'Ölçü paketi silindi.');
    }
}

