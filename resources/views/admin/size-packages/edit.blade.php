@extends('admin.layout.app')

@section('title', 'Ölçü Paketi Düzenle')
@section('header_title', 'Ölçü Paketi Düzenle')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Ölçü Paketi Düzenle</h1>
                <a href="{{ route('admin.size-packages.index') }}" class="btn btn-outline-secondary">Geri</a>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.size-packages.update', $package->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold">Paket Bilgisi</div>
                        <div class="card-body row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Paket Adı</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $package->name) }}" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" @checked(old('is_active', $package->is_active))>
                                    <label class="form-check-label" for="isActive">Aktif</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Açıklama</label>
                                <textarea name="description" class="form-control" rows="2">{{ old('description', $package->description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <strong>Paket Ölçüleri</strong>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">Ölçü Ekle</button>
                        </div>
                        <div class="card-body">
                            <div id="itemsContainer"></div>
                            <small class="text-muted">Rulo tipinde yükseklik boş bırakılabilir.</small>
                        </div>
                    </div>

                    <div class="mt-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Paketi Güncelle</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const itemsContainer = document.getElementById('itemsContainer');
            const addItemBtn = document.getElementById('addItemBtn');
            let itemIndex = 0;

            function addItemRow(item = {}) {
                const row = document.createElement('div');
                row.className = 'row g-2 border rounded p-2 mb-2';
                row.innerHTML = `
                    <div class="col-md-2">
                        <label class="form-label">Tip</label>
                        <select name="items[${itemIndex}][sale_type]" class="form-select sale-type">
                            <option value="fixed" ${item.sale_type === 'fixed' ? 'selected' : ''}>Sabit</option>
                            <option value="roll" ${item.sale_type === 'roll' ? 'selected' : ''}>Rulo</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Etiket</label>
                        <input type="text" name="items[${itemIndex}][label]" class="form-control" value="${item.label || ''}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">En (cm)</label>
                        <input type="number" min="1" name="items[${itemIndex}][width_cm]" class="form-control" value="${item.width_cm || ''}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Boy (cm)</label>
                        <input type="number" min="1" name="items[${itemIndex}][height_cm]" class="form-control height-input" value="${item.height_cm || ''}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-danger w-100 remove-item">Kaldır</button>
                    </div>
                `;
                itemsContainer.appendChild(row);

                const saleType = row.querySelector('.sale-type');
                const heightInput = row.querySelector('.height-input');
                function toggleHeight() {
                    const isRoll = saleType.value === 'roll';
                    heightInput.disabled = isRoll;
                    if (isRoll) {
                        heightInput.value = '';
                    }
                }
                saleType.addEventListener('change', toggleHeight);
                toggleHeight();

                row.querySelector('.remove-item').addEventListener('click', () => row.remove());
                itemIndex++;
            }

            addItemBtn.addEventListener('click', () => addItemRow({ sale_type: 'fixed' }));

            @php
                $initialItems = old('items', $package->items->map(fn($item) => [
                    'sale_type' => $item->sale_type,
                    'label' => $item->label,
                    'width_cm' => $item->width_cm,
                    'height_cm' => $item->height_cm,
                ])->values());
            @endphp
            const initialItems = @json($initialItems);
            if (initialItems.length) {
                initialItems.forEach(item => addItemRow(item));
            } else {
                addItemRow({ sale_type: 'fixed' });
            }
        });
    </script>
@endpush

