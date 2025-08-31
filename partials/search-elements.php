<div class="col-md-4" id="resultsCol">
  <div class="section left-section bg-light">
  
  <!-- Browse by Brand / Family -->
    <section class="mb-4">
      <div class="card">
        <div class="card-body">
          <div class="row g-3 align-items-end">
            <div class="col-md-4">
              <label for="brandSelect" class="form-label fw-semibold">Brand</label>
              <select id="brandSelect" class="form-select">
                <option value="">Select a brand…</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="familySelect" class="form-label fw-semibold">Model</label>
              <select id="familySelect" class="form-select" disabled>
                <option value="">Select a model…</option>
              </select>
            </div>
            <div class="col-md-4">
              <button id="browseBtn" type="button" class="btn btn-primary" disabled>Browse Watches</button>
            </div>
          </div>
          <div id="browseStatus" class="form-text mt-2" aria-live="polite"></div>
        </div>
      </div>
    </section>

    <!-- Search by Reference -->
    <section class="mb-4">
      <div class="card">
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="refQuery" class="form-label fw-semibold">Reference number</label>
              <input id="refQuery" type="text" class="form-control" placeholder="e.g., 1266 or 311.30" autocomplete="off" value="114300" />
              <div id="status" class="form-text mt-2" aria-live="polite"></div>
            </div>
          </div>
        </div>
      </div>
    </section>


    <?php /* include __DIR__ . '/chatgpt-search-element.php'; */ ?>

    <!-- Results -->
    <section id="results" class="row g-3">
    </section>

  </div><!-- Left Section -->
</div><!-- /.col-md-8 -->