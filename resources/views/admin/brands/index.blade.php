@extends('admin.layout')

@section('title', 'Markalar')
@section('page_title', 'Markalar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Markalar</li>
@endsection

@section('content')
    <div class="content-wrapper">
        <section class="content-header border-bottom pb-3 mb-3">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h1 class="fw-bold mb-1">Markalar</h1>
                        <small class="text-muted">Liste arama ve sayfalama destekler.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <input type="search" id="brandSearch" class="form-control" style="min-width:280px" placeholder="Marka ara...">
                        <button class="btn btn-primary" id="brandCreate">Yeni</button>
                        <button class="btn btn-outline-secondary" id="brandRefresh">Yenile</button>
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
                                        <th>Marka</th>
                                        <th>Slug</th>
                                        <th>Menşei</th>
                                        <th width="120">Durum</th>
                                        <th width="140" class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody id="brandTbody">
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">Yükleniyor...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                        <small class="text-muted" id="brandMeta">-</small>
                        <nav>
                            <ul class="pagination pagination-sm mb-0" id="brandPager"></ul>
                        </nav>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Brand Modal -->
    <div class="modal fade" id="brandModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="brandForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="brandModalTitle">Marka</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="brand_id" name="id" value="">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Ad (TR)</label>
                                <input type="text" class="form-control" id="brand_name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Slug (opsiyonel)</label>
                                <input type="text" class="form-control" id="brand_slug" name="slug" placeholder="otomatik üretilebilir">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Menşei (opsiyonel)</label>
                                <input type="text" class="form-control" id="brand_origin" name="origin">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Ülke kodu (opsiyonel)</label>
                                <input type="text" class="form-control" id="brand_origin_country_code" name="origin_country_code" maxlength="2" placeholder="TR, DE, ...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Logo (opsiyonel)</label>
                                <input type="file" class="form-control" id="brand_logo" name="logo" accept=".png,.webp,.jpg,.jpeg,image/png,image/webp,image/jpeg">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Sıra</label>
                                <input type="number" class="form-control" id="brand_order" name="order" value="0">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="brand_is_active" name="is_active" value="1" checked>
                                    <label class="form-check-label fw-bold" for="brand_is_active">Aktif</label>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-danger mt-3 d-none" id="brandFormError"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Vazgeç</button>
                        <button type="submit" class="btn btn-success" id="brandSaveBtn">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(() => {
  const tbody = document.getElementById('brandTbody');
  const pager = document.getElementById('brandPager');
  const meta  = document.getElementById('brandMeta');
  const search = document.getElementById('brandSearch');
  const refresh = document.getElementById('brandRefresh');
  const createBtn = document.getElementById('brandCreate');
  const modalEl = document.getElementById('brandModal');
  const modal = new bootstrap.Modal(modalEl);
  const form = document.getElementById('brandForm');
  const errBox = document.getElementById('brandFormError');
  const modalTitle = document.getElementById('brandModalTitle');
  const saveBtn = document.getElementById('brandSaveBtn');

  const csrf = @json(csrf_token());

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
      tbody.innerHTML = rows.map(r => {
        const name = r.display_name || r.name_translated || r.name || ('Marka #' + r.id);
        const origin = r.origin || '-';
        const status = r.is_active ? `<span class="badge bg-success px-3 py-2">Aktif</span>` : `<span class="badge bg-danger px-3 py-2">Pasif</span>`;
        return `
          <tr class="border-bottom">
            <td class="fw-semibold text-muted">#${escapeHtml(r.id)}</td>
            <td class="fw-bold">${escapeHtml(name)}</td>
            <td class="text-muted">${escapeHtml(r.slug || '-') }</td>
            <td>${escapeHtml(origin)}</td>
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

  function resetForm() {
    form.reset();
    document.getElementById('brand_id').value = '';
    document.getElementById('brand_order').value = '0';
    document.getElementById('brand_is_active').checked = true;
    errBox.classList.add('d-none');
    errBox.innerHTML = '';
    document.getElementById('brand_logo').value = '';
  }

  function openCreate() {
    resetForm();
    modalTitle.textContent = 'Yeni Marka';
    modal.show();
  }

  async function openEdit(id) {
    resetForm();
    modalTitle.textContent = 'Marka Düzenle';
    saveBtn.disabled = true;
    modal.show();

    const res = await fetch(`{{ url('admin/brands') }}/${id}`, { headers: { 'Accept': 'application/json' }});
    const payload = await res.json();
    const r = payload.data || payload;

    document.getElementById('brand_id').value = r.id ?? id;
    document.getElementById('brand_name').value = (r.name_translated || r.display_name || r.name || '');
    document.getElementById('brand_slug').value = r.slug || '';
    document.getElementById('brand_origin').value = r.origin || '';
    document.getElementById('brand_origin_country_code').value = r.origin_country_code || '';
    document.getElementById('brand_order').value = r.order ?? 0;
    document.getElementById('brand_is_active').checked = !!r.is_active;
    saveBtn.disabled = false;
  }

  async function doDelete(id) {
    if (!confirm('Bu marka silinsin mi?')) return;
    await fetch(`{{ url('admin/brands') }}/${id}`, {
      method: 'DELETE',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
    });
    load();
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    errBox.classList.add('d-none');
    errBox.innerHTML = '';

    const id = document.getElementById('brand_id').value;
    const fd = new FormData();
    fd.append('name', document.getElementById('brand_name').value);
    fd.append('slug', document.getElementById('brand_slug').value);
    fd.append('origin', document.getElementById('brand_origin').value);
    fd.append('origin_country_code', document.getElementById('brand_origin_country_code').value);
    fd.append('order', document.getElementById('brand_order').value);
    fd.append('is_active', document.getElementById('brand_is_active').checked ? '1' : '0');
    const logo = document.getElementById('brand_logo').files[0];
    if (logo) fd.append('logo', logo);

    saveBtn.disabled = true;
    try {
      const url = id ? `{{ url('admin/brands') }}/${id}` : `{{ url('admin/brands') }}`;
      const method = id ? 'POST' : 'POST';
      if (id) fd.append('_method', 'PUT');

      const res = await fetch(url, {
        method,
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

