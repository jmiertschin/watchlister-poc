<?php
/**
 * ChatGPT Fallback Search (Bootstrap 5)
 * - Lets the user describe a watch (ref, brand, visual description).
 * - Server calls OpenAI (api-openai.php) and returns structured candidates.
 * - Renders cards identical to WatchBase results; selection reuses watch:selected flow.
 *
 * Requires in config.php:
 *   define('OPENAI_API_KEY', 'sk-...');
 *
 * Endpoints provided by api-openai.php below.
 */
?>
<section class="mb-4">
  <div class="card">
    <div class="card-body">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
        <h2 class="h6 mb-0">ChatGPT Fallback Search</h2>
        <div class="text-muted small">Use when a watch isn’t found in WatchBase.</div>
      </div>

      <div class="row g-3 align-items-end">
        <div class="col-12">
          <label for="gptQuery" class="form-label fw-semibold">Describe the watch</label>
          <textarea id="gptQuery" class="form-control" rows="3"
            placeholder="Examples: 'Rolex 16030 Datejust silver dial' or 'Omega Speedmaster Moonwatch 311.30.42...'"
            >Rolex 16030 Datejust silver dial</textarea>
        </div>
        <div class="col-12 d-flex gap-2">
          <button id="gptSearchBtn" class="btn btn-outline-primary">
            Find with ChatGPT
          </button>
          <div id="gptStatus" class="form-text" aria-live="polite"></div>
        </div>
      </div>

      <!-- Results grid (same layout as WatchBase results) -->
      <div id="gptResults" class="row g-3 mt-3"></div>
    </div>
  </div>
</section>
