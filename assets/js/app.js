// assets/js/app.js
(function () {
  // Elements
  const $q = document.getElementById('refQuery');
  const $results = document.getElementById('results');
  const $status = document.getElementById('status');

  const $brand = document.getElementById('brandSelect');
  const $family = document.getElementById('familySelect');
  const $browseBtn = document.getElementById('browseBtn');
  const $browseStatus = document.getElementById('browseStatus');

  // Modal
  const modalEl = document.getElementById('details');
  const detailsModal = new bootstrap.Modal(modalEl);
  const $detailsBody = document.getElementById('detailsBody');

  let lastController = null;
  let debounceTimer = null;
  let brandTS = null;
  let familyTS = null;
  let advanceToFamilyAfterLoad = false;

  const resultsCol = document.getElementById('resultsCol');
  const formCol    = document.getElementById('formCol');
  const toggleBtn  = document.getElementById('toggle-size');

  function widenFormLayout() {
    // Only adjust on md+ (Bootstrap breakpoint parity); on mobile it stays stacked
    if (window.matchMedia('(min-width: 768px)').matches) {
      resultsCol.classList.remove('col-md-8');
      resultsCol.classList.add('col-md-4');

      formCol.classList.remove('col-md-4');
      formCol.classList.add('col-md-8');
    }
  }

  function resetLayout() {
    if (window.matchMedia('(min-width: 768px)').matches) {
      resultsCol.classList.remove('col-md-4');
      resultsCol.classList.add('col-md-8');

      formCol.classList.remove('col-md-8');
      formCol.classList.add('col-md-4');
    }
  }

  function isMdUp() {
    return window.matchMedia('(min-width: 768px)').matches;
  }

  function isWidened() {
    // Widened = results 4 / form 8 (your widenFormLayout state)
    return resultsCol.classList.contains('col-md-4') &&
           formCol.classList.contains('col-md-8');
  }

  function updateToggleButton() {
    if (!isMdUp()) {
      toggleBtn.disabled = true;
      toggleBtn.textContent = '«';
      toggleBtn.setAttribute('aria-pressed', 'false');
      toggleBtn.setAttribute('aria-label', 'Expand form width');
      return;
    }
    toggleBtn.disabled = false;
    const widened = isWidened();
    toggleBtn.textContent = widened ? '«' : '»';
    toggleBtn.setAttribute('aria-pressed', widened ? 'true' : 'false');
    toggleBtn.setAttribute(
      'aria-label',
      widened ? 'Collapse form width' : 'Expand form width'
    );
  }

  // Wire the click: toggle layouts and glyph
  toggleBtn.addEventListener('click', () => {
    if (!isMdUp()) return; // respect your breakpoint rule
    if (isWidened()) {
      resetLayout();
    } else {
      widenFormLayout();
    }
    updateToggleButton();
  });

  // Keep button state in sync on load and resize
  window.addEventListener('resize', updateToggleButton);
  document.addEventListener('DOMContentLoaded', updateToggleButton);

  // ---------- Init: load brands ----------
  init();

  async function init() {
    try {
      setBrowseStatus('Loading brands…');
      const res = await fetch(window.POC.endpoints.brands);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const json = await res.json();
      if (!json.success) throw new Error(json.message || 'Failed to load brands');
      populateBrands(json.brands || []);
      setBrowseStatus('');
    } catch (e) {
      setBrowseStatus(`Error: ${e.message}`);
    }
  }

  function populateBrands(brands) {
    const sorted = (brands || []).slice().sort((a,b) => a.name.localeCompare(b.name));

    // Rebuild native select for accessibility/fallback
    $brand.innerHTML = `<option value="">Select a brand…</option>` + sorted
      .map(b => `<option value="${escapeHtml(b.id)}">${escapeHtml(b.name)}</option>`)
      .join('');
    $brand.disabled = false;

    if (!brandTS) {
      brandTS = new TomSelect('#brandSelect', {
        valueField: 'id',
        labelField: 'name',
        searchField: 'name',
        options: sorted,
        create: false,
        allowEmptyOption: true,
        placeholder: 'Select or type a brand…',
        sortField: { field: 'name', direction: 'asc' },
        maxOptions: 5000,
      });

      // When user selects a brand (mouse/keyboard/API), fetch families and plan to focus Family
      brandTS.on('item_add', () => {
        advanceToFamilyAfterLoad = true;
        $brand.dispatchEvent(new Event('change', { bubbles: true }));
      });
    } else {
      // Refresh options if brands are reloaded
      brandTS.clearOptions();
      brandTS.addOptions(sorted);
      brandTS.refreshOptions(false);
    }
  }

  function populateFamilies(families) {
    const sorted = (families || []).slice().sort((a,b) => a.name.localeCompare(b.name));

    $family.innerHTML = (sorted.length
      ? `<option value="">All families</option>`
      : `<option value="">(No families; use "Browse Watches")</option>`);

    if (sorted.length) {
      $family.innerHTML += sorted
        .map(f => `<option value="${escapeHtml(f.id)}">${escapeHtml(f.name)}</option>`)
        .join('');
    }

    $family.disabled = sorted.length === 0;

    if (!familyTS) {
      familyTS = new TomSelect('#familySelect', {
        valueField: 'id',
        labelField: 'name',
        searchField: 'name',
        options: sorted,
        create: false,
        allowEmptyOption: true,
        placeholder: sorted.length ? 'All families' : '(No families)',
        sortField: { field: 'name', direction: 'asc' },
      });

      // When a family is selected, move focus to Browse button
      familyTS.on('item_add', () => {
        setTimeout(() => $browseBtn.focus(), 0);
      });

    } else {
      // Refresh Tom Select options
      familyTS.clear();
      familyTS.clearOptions();
      familyTS.addOptions(sorted);
      familyTS.setTextboxValue('');
      familyTS.refreshOptions(false);
      $family.value = '';
    }

    // If we came here from Brand selection, focus Family now (or skip to Browse if none)
    if (advanceToFamilyAfterLoad) {
      advanceToFamilyAfterLoad = false;
      if ($family.disabled) {
        setTimeout(() => $browseBtn.focus(), 0);
      } else {
        setTimeout(() => familyTS?.focus(), 0);
      }
    }
  }

  $brand.addEventListener('change', async () => {
    const brandId = $brand.value;
    $family.innerHTML = `<option value="">Select a family…</option>`;
    $family.disabled = true;
    $browseBtn.disabled = true;
    if (!brandId) return;

    try {
      setBrowseStatus('Loading families…');
      const res = await fetch(`${window.POC.endpoints.families}&brand=${encodeURIComponent(brandId)}`);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const json = await res.json();
      if (!json.success) throw new Error(json.message || 'Failed to load families');

      populateFamilies(json.families || []);
      $browseBtn.disabled = false;
      setBrowseStatus('');
    } catch (e) {
      setBrowseStatus(`Error: ${e.message}`);
    }
  });

  $family.addEventListener('change', () => {
    $browseBtn.disabled = !$brand.value; // brand is required
  });

  $browseBtn.addEventListener('click', async () => {
    if (!$brand.value) return;
    const brandId = $brand.value;
    const familyId = $family.value ? $family.value : '';
    try {
      setBrowseStatus('Loading watches…');
      const url = `${window.POC.endpoints.watches}&brand=${encodeURIComponent(brandId)}${familyId ? '&family=' + encodeURIComponent(familyId) : ''}`;
      const res = await fetch(url);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const json = await res.json();
      if (!json.success) throw new Error(json.message || 'Failed to load watches');

      renderResults(json.results || []);
      setBrowseStatus(`${(json.results || []).length} result(s)`);

      // After rendering, move focus to the first "View Details" button if it exists
      setTimeout(() => {
        const firstBtn = document.querySelector('#results .btn.btn-sm.btn-outline-primary');
        if (firstBtn) firstBtn.focus();
      }, 0);

    } catch (e) {
      setBrowseStatus(`Error: ${e.message}`);
    }
  });

  // ---------- Reference search ----------
  $q.addEventListener('input', function () {
    const val = $q.value.trim();
    clearTimeout(debounceTimer);
    if (!val) {
      $results.innerHTML = '';
      setStatus('');
      return;
    }
    debounceTimer = setTimeout(() => search(val), 250);
  });

  async function search(query) {
    if (lastController) lastController.abort();
    lastController = new AbortController();

    setStatus('Searching…');

    try {
      const url = `${window.POC.endpoints.search}&q=${encodeURIComponent(query)}`;
      const res = await fetch(url, { signal: lastController.signal });
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const json = await res.json();
      if (!json.success) throw new Error(json.message || 'Search failed');
      renderResults(json.results);
      setStatus(`${json.results.length} result(s)`);
    } catch (err) {
      if (err.name === 'AbortError') return;
      setStatus(`Error: ${err.message}`);
      $results.innerHTML = '';
    }
  }

  // ---------- Results: horizontal cards ----------
  function renderResults(items) {
    if (!Array.isArray(items) || items.length === 0) {
      $results.innerHTML = '<div class="col-12 text-muted">No matches found.</div>';
      return;
    }

    const html = items.map(item => {
      const thumb = item.thumb
        ? `<img src="${escapeHtml(item.thumb)}" class="watch-thumb-img" alt="Thumbnail of ${escapeHtml(item.name || 'watch')}">`
        : `<div class="d-flex align-items-center justify-content-center bg-light text-muted rounded-start watch-thumb-box">No Image</div>`;

      return `
        <div class="col-12 col-md-6">
          <div class="card h-100">
            <div class="row g-0 align-items-stretch">
              <div class="col-auto d-flex align-items-center">
                <div class="watch-thumb-box d-flex align-items-center justify-content-center">
                  ${thumb}
                </div>
              </div>
              <div class="col">
                <div class="card-body p-3">
                  <h6 class="card-subtitle mb-1 text-muted">${escapeHtml(item.brand || '')}${item.family ? ' · ' + escapeHtml(item.family) : ''}</h6>
                  <h5 class="card-title mb-1">${escapeHtml(item.name || '')}</h5>
                  <p class="card-text mb-2"><small class="text-muted">Ref: ${escapeHtml(item.refnr || '')}</small></p>
                  <button class="btn btn-sm btn-outline-primary" data-id="${item.id}">
                    View Details
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>`;
    }).join('');

    $results.innerHTML = html;

    $results.querySelectorAll('button[data-id]').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        if (id) loadDetails(id);
      });
    });
  }

  // ---------- Details modal ----------
  async function loadDetails(id) {
    setStatus('Loading details…');

    // Show a spinner in the body
    $detailsBody.innerHTML = `
      <div class="d-flex align-items-center p-3">
        <div class="spinner-border me-2" role="status" aria-hidden="true"></div>
        <div>Fetching watch details…</div>
      </div>`;

    // Open modal (safe to call multiple times)
    detailsModal.show();

    try {
      const url = `${window.POC.endpoints.watch}&id=${encodeURIComponent(id)}`;
      const res = await fetch(url);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const json = await res.json();
      if (!json.success) throw new Error(json.message || 'Load failed');

      renderDetails(json.watch || {});
      setStatus('Details loaded');
    } catch (err) {
      setStatus(`Error: ${err.message}`);
      $detailsBody.innerHTML = `
        <div class="alert alert-danger m-3" role="alert">
          Failed to load details: ${escapeHtml(err.message)}
        </div>`;
    }
  }


  function renderDetails(w) {
    // Common fields with safe fallbacks
    const brand   = path(w, 'brand.name') || '';
    const family  = path(w, 'family.name') || '';
    const ref     = w.refnr || w.reference || w.reference_number || '';
    const title   = w.name || [brand, family].filter(Boolean).join(' · ') || 'Watch Details';

    // Image (hero or thumb)
    const img = (Array.isArray(w.images) && w.images.length ? w.images[0] : (w.thumb || ''));

    // Requested quick-specs
    const dialColor   = path(w, 'dial.color') || w.dial_color || '';
    const dialFinish  = path(w, 'dial.finish') || w.dial_finish || '';
    // Case materials might be an array or a single string in some payloads
    const caseMatsArr = path(w, 'case.materials');
    const caseMaterial = Array.isArray(caseMatsArr) && caseMatsArr.length
      ? caseMatsArr.join(', ')
      : (w.case_material || path(w, 'case.material') || '');
    const caliberDiameter = path(w, 'caliber.diameter') || w.caliber_diameter || '';
    const movement = path(w, 'caliber.type') || w.movement || '';
    // Caliber ref can live under different keys; prefer a pure reference number if present
    const caliberRef = path(w, 'caliber.reference') || path(w, 'caliber.ref') || path(w, 'caliber.name') || '';

    // Build HTML: card style mirroring result cards
    const cardHtml = `
      <div class="card border-0">
        <div class="row g-0 align-items-stretch">
          <!-- Left: 137x137 thumb box -->
          <div class="col-auto d-flex align-items-center">
            <div class="watch-thumb-box d-flex align-items-center justify-content-center">
              ${img
                ? `<img src="${escapeHtml(img)}" class="watch-thumb-img" alt="${escapeHtml(title)}">`
                : `<div class="d-flex align-items-center justify-content-center bg-light text-muted rounded-start watch-thumb-box">No Image</div>`
              }
            </div>
          </div>

          <!-- Right: main info -->
          <div class="col">
            <div class="card-body p-3">
              <h5 class="card-title mb-1">${escapeHtml([ref, brand, family].filter(Boolean).join(' · '))}</h5>
              <h5 class="card-title mb-3 text-muted fw-light">${escapeHtml(title)}</h5>

              <div class="row g-2">
                ${dialColor     ? specBox('Dial Color', dialColor) : ''}
                ${dialFinish    ? specBox('Dial Finish', dialFinish) : ''}
                ${caseMaterial  ? specBox('Case Material', caseMaterial, true) : ''}
                ${caliberDiameter ? specBox('Caliber Diameter', caliberDiameter) : ''}
                ${movement      ? specBox('Movement', movement) : ''}
                ${caliberRef    ? specBox('Caliber Ref #', caliberRef) : ''}
              </div>
            </div>
          </div>
        </div>
      </div>
    `;

    $detailsBody.innerHTML = cardHtml;

    // Focus the primary action when modal opens
    modalEl.addEventListener('shown.bs.modal', onModalShownOnce, { once: true });

    // Wire buttons
    const useBtn = document.getElementById('useWatchBtn');
    const closeBtn = document.getElementById('detailsClose');

    // Example selection hook; replace with your app logic
    useBtn.onclick = () => {
      window.dispatchEvent(new CustomEvent('watch:selected', { detail: w }));
      detailsModal.hide();
      widenFormLayout();
      setTimeout(() => {
        document.getElementById('f_sku')?.focus(); // pick your preferred first field
      }, 0);
    };

    closeBtn.onclick = () => {
      // Return focus to the first "View Details" in results for smooth keyboard flow
      setTimeout(() => {
        const firstBtn = document.querySelector('#results .btn.btn-sm.btn-outline-primary');
        if (firstBtn) firstBtn.focus();
      }, 0);
    };

    // Show the modal (you already call detailsModal.show() before fetching;
    // this keeps compatibility if renderDetails gets called standalone)
    if (!modalEl.classList.contains('show')) {
      detailsModal.show();
    }

    // --- helpers (scoped) ---
    function specBox(label, value, wide = false) {
      const col = wide ? 'col-12 col-lg-4' : 'col-6 col-lg-4';
      return `
        <div class="${col}">
          <div class="small text-muted mb-1">${escapeHtml(label)}</div>
          <div class="fw-semibold">${escapeHtml(String(value))}</div>
        </div>
      `;
    }

    function onModalShownOnce() {
      // Prefer focusing the primary action
      document.getElementById('useWatchBtn')?.focus();
    }
  }


  // ---------- Helpers ----------
  function setStatus(msg) { $status.textContent = msg || ''; }
  function setBrowseStatus(msg) { $browseStatus.textContent = msg || ''; }
  function path(obj, p) {
    try { return p.split('.').reduce((o, k) => (o || {})[k], obj); }
    catch (e) { return undefined; }
  }
  function escapeHtml(s) {
    return String(s)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
  }
})();
