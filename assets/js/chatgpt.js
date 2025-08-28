(function () {
  const $q = document.getElementById('gptQuery');
  const $btn = document.getElementById('gptSearchBtn');
  const $status = document.getElementById('gptStatus');
  const $grid = document.getElementById('gptResults');

  if (!$q || !$btn || !$grid) return;

  $btn.addEventListener('click', async () => {
    const query = ($q.value || '').trim();
    if (!query) {
      $status.textContent = 'Please enter a description.';
      return;
    }
    $status.textContent = 'Asking ChatGPT…';
    $btn.disabled = true;
    $grid.innerHTML = '';

    try {
      const res = await fetch('api-openai.php?action=gpt_search', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({ q: query })
      });
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const json = await res.json();
      if (!json.success) throw new Error(json.message || 'Search failed');

      renderGPTResults(json.results || []);
      $status.textContent = `${(json.results || []).length} candidate(s)`;
    } catch (e) {
      $status.textContent = `Error: ${e.message}`;
    } finally {
      $btn.disabled = false;
    }
  });

  function renderGPTResults(items) {
    if (!items.length) {
      $grid.innerHTML = '<div class="col-12 text-muted">No candidates found.</div>';
      return;
    }

    const html = items.map(item => {
      const brand  = item.brand || '';
      const family = item.family || '';
      const name   = item.name || '';
      const ref    = item.refnr || '';
      const thumb  = item.thumb;

      const img = thumb
        ? `<img src="${escapeHtml(thumb)}" class="watch-thumb-img" alt="Thumbnail of ${escapeHtml(name)}">`
        : `<div class="d-flex align-items-center justify-content-center bg-light text-muted rounded-start watch-thumb-box">No Image</div>`;

      return `
        <div class="col-12 col-md-6">
          <div class="card h-100">
            <div class="row g-0 align-items-stretch">
              <div class="col-auto d-flex align-items-center">
                <div class="watch-thumb-box d-flex align-items-center justify-content-center">
                  ${img}
                </div>
              </div>
              <div class="col">
                <div class="card-body p-3">
                  <h6 class="card-subtitle mb-1 text-muted">${escapeHtml(brand)}${family ? ' · ' + escapeHtml(family) : ''}</h6>
                  <h5 class="card-title mb-1">${escapeHtml(name)}</h5>
                  ${ref ? `<p class="card-text mb-2"><small class="text-muted">Ref: ${escapeHtml(ref)}</small></p>` : ''}
                  <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-primary" data-use="1">Use this</button>
                    <button class="btn btn-sm btn-outline-secondary" data-details="1">View Details</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>`;
    }).join('');

    $grid.innerHTML = html;

    // Wire buttons
    $grid.querySelectorAll('button[data-use]').forEach((btn, idx) => {
      btn.addEventListener('click', () => useCandidate(items[idx]));
    });
    $grid.querySelectorAll('button[data-details]').forEach((btn, idx) => {
      btn.addEventListener('click', () => openDetails(items[idx]));
    });
  }

  function useCandidate(item) {
    // Normalize to the same shape your intake listener expects
    const w = normalizeToWatchObject(item);
    window.dispatchEvent(new CustomEvent('watch:selected', { detail: w }));

    // Optionally widen the form
    if (typeof widenFormLayout === 'function') widenFormLayout();
    document.getElementById('f_title')?.focus();
  }

  function openDetails(item) {
    const w = normalizeToWatchObject(item);
    // Reuse your existing modal renderer
    if (typeof renderDetails === 'function') {
      renderDetails(w);
    }
  }

  function normalizeToWatchObject(item) {
    return {
      brand:  { name: item.brand || '' },
      family: { name: item.family || '' },
      name: item.name || '',
      refnr: item.refnr || '',
      reference_number: item.refnr || '',
      thumb: item.thumb || '',
      images: Array.isArray(item.images) ? item.images : (item.thumb ? [item.thumb] : []),

      caliber: {
        type: item.caliber?.type || '',
        name: item.caliber?.name || '',
        reference_number: item.caliber?.reference || '',
        diameter: item.caliber?.diameter || '',
        powerreserve: item.caliber?.power_reserve || '',
        frequency: item.caliber?.frequency || '',
        jewels: item.caliber?.jewels || '',
        display: item.caliber?.display || ''
      },
      case: {
        materials: Array.isArray(item.case?.materials) ? item.case.materials : (item.case?.materials ? [item.case.materials] : []),
        diameter: item.case?.diameter || '',
        lugwidth: item.case?.lugwidth || '',
        glass: item.case?.glass || '',
        back: item.case?.back || '',
        shape: item.case?.shape || '',
      },
      dial: {
        color: item.dial?.color || '',
        finish: item.dial?.finish || '',
      },
      waterresistance: item.case?.water_resistance || item.water_resistance || '',
      released: item.year || ''
    };
  }

  function escapeHtml(s) {
    return String(s ?? '')
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;')
      .replace(/'/g,'&#039;');
  }
})();
