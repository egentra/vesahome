@extends('admin.layout')

@section('title', 'Koleksiyonlar')
@section('page_title', 'Koleksiyonlar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Koleksiyonlar</li>
@endsection

@section('content')
    <div class="content-wrapper">
        <section class="content-header border-bottom pb-3 mb-3">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h1 class="fw-bold mb-1">Koleksiyonlar</h1>
                        <small class="text-muted">Markaya bağlı koleksiyonlar (çok dilli).</small>
                    </div>
                    <div class="d-flex gap-2">
                        <input type="search" id="collectionSearch" class="form-control" style="min-width:280px" placeholder="Koleksiyon ara...">
                        <button class="btn btn-primary" id="collectionCreate">Yeni</button>
                        <button class="btn btn-outline-secondary" id="collectionRefresh">Yenile</button>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-light">
                                    <tr class="text-muted small text-uppercase">
                                        <th width="80">#</th>
                                        <th>Koleksiyon</th>
                                        <th>Marka</th>
                                        <th>Slug</th>
                                        <th width="120">Durum</th>
                                        <th width="140" class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody id="collectionTbody">
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">Yükleniyor...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                        <small class="text-muted" id="collectionMeta">-</small>
                        <nav>
                            <ul class="pagination pagination-sm mb-0" id="collectionPager"></ul>
                        </nav>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Collection Modal -->
    <div class="modal fade" id="collectionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="collectionForm" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="collectionModalTitle">Koleksiyon</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="collection_id" value="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Marka *</label>
                                <select class="form-select" id="collection_brand_id" required></select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Ad (TR) *</label>
                                <input type="text" class="form-control" id="collection_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Slug (TR) (opsiyonel)</label>
                                <input type="text" class="form-control" id="collection_slug" placeholder="boş bırakılırsa otomatik">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Görsel (opsiyonel)</label>
                                <input type="file" class="form-control" id="collection_image" accept=".png,.webp,.jpg,.jpeg,image/png,image/webp,image/jpeg">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Açıklama (TR)</label>
                                <textarea class="form-control" id="collection_description" rows="3"></textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Sıra</label>
                                <input type="number" class="form-control" id="collection_order" value="0">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="collection_is_active" checked>
                                    <label class="form-check-label fw-bold" for="collection_is_active">Aktif</label>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-danger mt-3 d-none" id="collectionFormError"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Vazgeç</button>
                        <button type="submit" class="btn btn-success" id="collectionSaveBtn">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(() => {
  const tbody = document.getElementById('collectionTbody');
  const pager = document.getElementById('collectionPager');
  const meta  = document.getElementById('collectionMeta');
  const search = document.getElementById('collectionSearch');
  const refresh = document.getElementById('collectionRefresh');
  const createBtn = document.getElementById('collectionCreate');
  const modalEl = document.getElementById('collectionModal');
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById('collectionForm');
  const errBox = document.getElementById('collectionFormError');
  const modalTitle = document.getElementById('collectionModalTitle');
  const saveBtn = document.getElementById('collectionSaveBtn');
  const brandSelect = document.getElementById('collection_brand_id');

  const csrf = @json(csrf_token());
  const adminLocale = @json(config('locales.admin_input_locale', 'tr'));

  let state = { page: 1, q: '' };
  let debounce;

  function escapeHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]));
  }

  async function load() {
    tbody.innerHTML = `<tr><td colspan="5" class="text-center py-5 text-muted">Yükleniyor...</td></tr>`;
    pager.innerHTML = '';
    meta.textContent = '-';

    const url = new URL(window.location.href);
    url.searchParams.set('page', state.page);
    url.searchParams.set('per_page', 20);
    if (state.q) url.searchParams.set('q', state.q);
    url.searchParams.set('json', '1');

    const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' }});
    const data = await res.json();

    const rows = data.data || [];
    if (!rows.length) {
      tbody.innerHTML = `<tr><td colspan="6" class="text-center py-5 text-muted">Kayıt bulunamadı.</td></tr>`;
    } else {
      const adminLocale = @json(config('locales.admin_input_locale', 'tr'));
      tbody.innerHTML = rows.map(r => {
        const name = r.display_name || r.name_translated || (r.name && (r.name[adminLocale] || r.name.tr)) || ('Koleksiyon #' + r.id);
        const brand = (r.brand && (r.brand.display_name || r.brand.name_translated || r.brand.name)) || '-';
        const slug = (r.slug && (r.slug[adminLocale] || r.slug.tr)) || '-';
        const status = r.is_active ? `<span class="badge bg-success px-3 py-2">Aktif</span>` : `<span class="badge bg-danger px-3 py-2">Pasif</span>`;
        return `
          <tr class="border-bottom">
            <td class="fw-semibold text-muted">#${escapeHtml(r.id)}</td>
            <td class="fw-bold">${escapeHtml(name)}</td>
            <td>${escapeHtml(brand)}</td>
            <td class="text-muted">${escapeHtml(slug)}</td>
            <td>${status}</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-primary" data-action="edit" data-id="${escapeHtml(r.id)}">Düzenle</button>
              <button class="btn btn-sm btn-outline-danger" data-action="delete" data-id="${escapeHtml(r.id)}">Sil</button>
            </td>
          </tr>
        `;
      }).join('');
    }

    const from = data.from ?? 0;
    const to = data.to ?? 0;
    const total = data.total ?? 0;
    meta.textContent = total ? `${from} - ${to} / ${total}` : 'Kayıt yok';

    const last = data.last_page || 1;
    const cur = data.current_page || 1;
    const start = Math.max(1, cur - 2);
    const end = Math.min(last, cur + 2);

    function pageBtn(p, label, disabled = false, active = false) {
      return `
        <li class="page-item ${disabled ? 'disabled' : ''} ${active ? 'active' : ''}">
          <a class="page-link" href="#" data-page="${p}">${label}</a>
        </li>`;
    }

    let html = '';
    html += pageBtn(1, '«', cur === 1);
    for (let p = start; p <= end; p++) html += pageBtn(p, String(p), false, p === cur);
    html += pageBtn(last, '»', cur === last);
    pager.innerHTML = html;
  }

  pager.addEventListener('click', (e) => {
    const a = e.target.closest('a[data-page]');
    if (!a) return;
    e.preventDefault();
    const p = Number(a.dataset.page);
    if (!p || p === state.page) return;
    state.page = p;
    load();
  });

  search.addEventListener('input', () => {
    clearTimeout(debounce);
    debounce = setTimeout(() => {
      state.q = search.value.trim();
      state.page = 1;
      load();
    }, 250);
  });

  refresh.addEventListener('click', () => load());
  createBtn.addEventListener('click', () => openCreate());

  tbody.addEventListener('click', async (e) => {
    const btn = e.target.closest('button[data-action]');
    if (!btn) return;
    const id = btn.dataset.id;
    const action = btn.dataset.action;
    if (action === 'edit') return openEdit(id);
    if (action === 'delete') return doDelete(id);
  });

  async function loadBrandsOptions(selectedId = '') {
    brandSelect.innerHTML = `<option value="">Yükleniyor...</option>`;
    const res = await fetch(`{{ url('admin/brands') }}?per_page=200`, { headers: { 'Accept': 'application/json' }});
    const data = await res.json();
    const rows = data.data || [];
    brandSelect.innerHTML = `<option value="">Seçiniz</option>` + rows.map(b => {
      const name = b.display_name || b.name_translated || b.name || ('Marka #' + b.id);
      const sel = String(selectedId) === String(b.id) ? 'selected' : '';
      return `<option value="${escapeHtml(b.id)}" ${sel}>${escapeHtml(name)}</option>`;
    }).join('');
  }

  function resetForm() {
    form.reset();
    document.getElementById('collection_id').value = '';
    document.getElementById('collection_order').value = '0';
    document.getElementById('collection_is_active').checked = true;
    document.getElementById('collection_image').value = '';
    errBox.classList.add('d-none');
    errBox.innerHTML = '';
  }

  async function openCreate() {
    resetForm();
    modalTitle.textContent = 'Yeni Koleksiyon';
    await loadBrandsOptions('');
    modal.show();
  }

  async function openEdit(id) {
    resetForm();
    modalTitle.textContent = 'Koleksiyon Düzenle';
    saveBtn.disabled = true;
    modal.show();

    const res = await fetch(`{{ url('admin/collections') }}/${id}`, { headers: { 'Accept': 'application/json' }});
    const payload = await res.json();
    const r = payload.data || payload;

    document.getElementById('collection_id').value = r.id ?? id;
    document.getElementById('collection_name').value = (r.name && (r.name[adminLocale] || r.name.tr)) || '';
    document.getElementById('collection_slug').value = (r.slug && (r.slug[adminLocale] || r.slug.tr)) || '';
    document.getElementById('collection_description').value = (r.description && (r.description[adminLocale] || r.description.tr)) || '';
    document.getElementById('collection_order').value = r.order ?? 0;
    document.getElementById('collection_is_active').checked = !!r.is_active;

    await loadBrandsOptions(r.brand_id || '');
    saveBtn.disabled = false;
  }

  async function doDelete(id) {
    if (!confirm('Bu koleksiyon silinsin mi?')) return;
    await fetch(`{{ url('admin/collections') }}/${id}`, {
      method: 'DELETE',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
    });
    load();
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    errBox.classList.add('d-none');
    errBox.innerHTML = '';

    const id = document.getElementById('collection_id').value;
    const fd = new FormData();
    fd.append('brand_id', brandSelect.value);
    fd.append('name', document.getElementById('collection_name').value);
    fd.append('slug', document.getElementById('collection_slug').value);
    fd.append('description', document.getElementById('collection_description').value);
    fd.append('order', document.getElementById('collection_order').value);
    fd.append('is_active', document.getElementById('collection_is_active').checked ? '1' : '0');
    const image = document.getElementById('collection_image').files[0];
    if (image) fd.append('image', image);

    saveBtn.disabled = true;
    try {
      const url = id ? `{{ url('admin/collections') }}/${id}` : `{{ url('admin/collections') }}`;
      if (id) fd.append('_method', 'PUT');
      const res = await fetch(url, {
        method: 'POST',
        body: fd,
        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
      });

      const json = await res.json().catch(() => ({}));
      if (!res.ok) {
        const msg = json.message || 'Kaydetme sırasında hata oluştu.';
        const errs = json.errors ? Object.values(json.errors).flat().map(escapeHtml).join('<br>') : '';
        errBox.innerHTML = errs ? `${escapeHtml(msg)}<br>${errs}` : escapeHtml(msg);
        errBox.classList.remove('d-none');
        return;
      }

      modal.hide();
      load();
    } finally {
      saveBtn.disabled = false;
    }
  });

  load();
})();
</script>
@endpush

