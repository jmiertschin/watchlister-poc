<?php
/**
 * WatchLister Intake / Listing Form (Bootstrap 5)
 */

if (!function_exists('wl_val')) {
  function wl_val($arr, $path, $default = '') {
    if (!is_array($arr)) return $default;
    $p = explode('.', $path);
    $v = $arr;
    foreach ($p as $k) {
      if (is_array($v) && array_key_exists($k, $v)) $v = $v[$k];
      else return $default;
    }
    return is_array($v) ? $v : (string)$v;
  }
  function wl_h($s) { return htmlspecialchars((string)$s ?? '', ENT_QUOTES, 'UTF-8'); }
}

$w = [];
if (isset($watch)) {
  $w = is_array($watch) ? $watch : (json_decode($watch, true) ?: []);
}

// Prefills from WatchBase
$brand    = wl_val($w, 'brand.name');
$family   = wl_val($w, 'family.name');
$ref      = wl_val($w, 'reference_number');
$title    = wl_val($w, 'name');
$gender   = wl_val($w, 'gender');
$released = wl_val($w, 'released');
$wr       = wl_val($w, 'waterresistance');

$cal_type   = wl_val($w, 'caliber.type');
$cal_ref    = wl_val($w, 'caliber.reference_number');
$cal_diam   = wl_val($w, 'caliber.diameter');
$cal_pr     = wl_val($w, 'caliber.powerreserve');
$cal_freq   = wl_val($w, 'caliber.frequency');
$cal_jewels = wl_val($w, 'caliber.jewels');

$case_mats   = wl_val($w, 'case.materials', []);
$case_mats_s = is_array($case_mats) ? implode(', ', $case_mats) : (string)$case_mats;
$case_diam   = wl_val($w, 'case.diameter');
$case_lug    = wl_val($w, 'case.lugwidth');
$case_back   = wl_val($w, 'case.back');
$case_glass  = wl_val($w, 'case.glass');
$case_shape  = wl_val($w, 'case.shape');

$dial_color  = wl_val($w, 'dial.color');
$dial_finish = wl_val($w, 'dial.finish');

$img_primary = '';
if (isset($w['images']) && is_array($w['images']) && count($w['images'])) {
  $img_primary = (string)$w['images'][0];
} elseif (!empty($w['thumb'])) {
  $img_primary = (string)$w['thumb'];
}
?>

<div class="col-md-8" id="formCol">
  <div class="section right-section bg-light">
    <form id="wl-intake-form" class="needs-validation" novalidate>
      <div class="row g-4">

        <!-- Identification -->
        <div class="col-12">
          <h5 class="mb-3">Identification</h5>

          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-4">
              <label class="form-label" for="f_brand">Brand</label>
              <input type="text" class="form-control" name="ident[brand]" id="f_brand" value="<?= wl_h($brand) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="f_family">Model</label>
              <input type="text" class="form-control" name="ident[family]" id="f_family" value="<?= wl_h($family) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="f_ref">Reference Number</label>
              <input type="text" class="form-control" name="ident[reference]" id="f_ref" value="<?= wl_h($ref) ?>">
            </div>
          </div>

          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-4">
              <label class="form-label" for="f_serial">Serial Number</label>
              <input type="text" class="form-control" name="ident[serial]" id="f_serial" value="">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="f_sku">SKU (internal)</label>
              <input type="text" class="form-control" name="ident[sku]" id="f_sku" value="" placeholder="Enter internal SKU">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="f_purchase_date">Purchase Date</label>
              <input type="date" class="form-control" name="ident[purchase_date]" id="f_purchase_date" value="">
            </div>
          </div>

          <!-- Watch ID composer -->
          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_watch_id">Watch ID</label>
              <input type="text" class="form-control" name="ident[watch_id]" id="f_watch_id" value="" placeholder="e.g., 195-827">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_var_code">Variable Code</label>
              <input type="text" class="form-control" name="ident[var_code]" id="f_var_code" value="" placeholder="e.g., 4">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_ship_code">Ship Code</label>
              <input type="text" class="form-control" name="ident[ship_code]" id="f_ship_code" value="" placeholder="e.g., L25">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_full_watch_id">Full Watch ID</label>
              <input type="text" class="form-control" name="ident[full_watch_id]" id="f_full_watch_id" value="" readonly>
              <!-- <div class="form-text">Format: Watch ID / Variable Code / Ship Code (e.g., 195-827 / 4 / L25)</div> -->
            </div>
          </div>

          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_prod_month">Production Month</label>
              <select class="form-select" name="ident[production_month]" id="f_prod_month">
                <option value="">–</option>
                <option value="1">Jan</option>
                <option value="2">Feb</option>
                <option value="3">Mar</option>
                <option value="4">Apr</option>
                <option value="5">May</option>
                <option value="6">Jun</option>
                <option value="7">Jul</option>
                <option value="8">Aug</option>
                <option value="9">Sep</option>
                <option value="10">Oct</option>
                <option value="11">Nov</option>
                <option value="12">Dec</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_year">Production Year</label>
              <input type="text" class="form-control" name="ident[year]" id="f_year" value="<?= wl_h($released) ?>" pattern="^\d{4}$" placeholder="YYYY" inputmode="numeric">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_date_approx">Approximate Date?</label>
              <select class="form-select" name="ident[date_approx]" id="f_date_approx">
                <option value="0">No</option>
                <option value="1">Yes</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_gender">Gender</label>
              <select class="form-select" name="ident[gender]" id="f_gender">
                <?php $gmap = ['M'=>'Men','F'=>'Women','X'=>'Unisex',''=>'–']; $sel = $gmap[$gender] ?? ''; ?>
                <option value="">–</option>
                <option <?= $sel==='Men'?'selected':'' ?> value="Men">Men</option>
                <option <?= $sel==='Women'?'selected':'' ?> value="Women">Women</option>
                <option <?= $sel==='Unisex'?'selected':'' ?> value="Unisex">Unisex</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_max_wrist">Max Wrist (in)</label>
              <input type="text" class="form-control" name="condition[max_wrist]" id="f_max_wrist" placeholder="e.g., 7.75">
            </div>
          </div>
        </div>
        <!-- /Identification -->

        <!-- Accessories -->
        <div class="col-12">
          <h5 class="mb-3">Accessories</h5>

          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_complete_set">Complete Set?</label>
              <select class="form-select" name="accessories[complete_set]" id="f_complete_set">
                <option value="">–</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_fully_linked">Fully Linked?</label>
              <select class="form-select" name="accessories[fully_linked]" id="f_fully_linked">
                <option value="">–</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
              </select>
            </div>
          </div>

          <div class="col-9">
            <label class="form-label">Accessories Included</label>
            <div class="row g-2">
              <?php
                $acc = [
                  'box'=>'Box','outer_box'=>'Outer Box','guarantee_card'=>'Guarantee Card / Papers',
                  'operating_manual'=>'Operating Manual','warranty_booklet'=>'Warranty/Service Booklet',
                  'pictograms'=>'Pictograms','chronometer_cert'=>'Chronometer Certificate',
                  'hangtag'=>'Hangtag','sn_matched_hangtag'=>'Serial# Matched Hangtag',
                  'sleeve'=>'Book/Card/Papers Sleeve','bezel_cover'=>'Bezel Cover','tools'=>'Tool(s)',
                  'cloth'=>'Cleaning Cloth'
                ];
                foreach ($acc as $k=>$label): ?>
                  <div class="col-md-4">
                    <div class="form-check">
                      <input class="form-check-input acc-item" type="checkbox" value="1" id="acc_<?= $k ?>" name="accessories[<?= $k ?>]">
                      <label class="form-check-label" for="acc_<?= $k ?>"><?= wl_h($label) ?></label>
                    </div>
                  </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <!-- /Accessories -->

        <!-- Additional Steps -->
        <div class="col-12">
          <h5 class="mb-3">Additional Steps</h5>
          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_next_step">Next Step</label>
              <select class="form-select" name="next_step[action]" id="f_next_step">
                <option value="">–</option>
                <option>Pair with box</option>
                <option>Add Links</option>
                <option>SD Full Polish</option>
                <option>Touch Up</option>
                <option>Send to AA</option>
              </select>
            </div>
            <div class="col-md-5">
              <label class="form-label" for="f_next_notes">Notes</label>
              <textarea class="form-control" rows="3" name="next_step[notes]" id="f_next_notes"></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_next_complete">Complete?</label>
              <select class="form-select" name="next_step[complete]" id="f_next_complete">
                <option value="">–</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
              </select>
            </div>
            <div class="col-md-3">
              <button class="btn btn-secondary" type="button" id="f_add_step">➕ Add Step</button>
            </div>
          </div>
        </div>
        <!-- /Additional Steps -->

        <!-- Wear -->
        <div class="col-12">
          <h5 class="mb-3">Wear</h5>
          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_case_wear">Case</label>
              <select class="form-select" name="wear[case]" id="f_case_wear">
                <option value="">–</option><option>None</option><option>Barely Visible</option><option>Noticeable</option><option>Obvious</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_dial_wear">Dial</label>
              <select class="form-select" name="wear[dial]" id="f_dial_wear">
                <option value="">–</option><option>None</option><option>Barely Visible</option><option>Noticeable</option><option>Obvious</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_bezel_wear">Bezel</label>
              <select class="form-select" name="wear[bezel]" id="f_bezel_wear">
                <option value="">–</option><option>None</option><option>Barely Visible</option><option>Noticeable</option><option>Obvious</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_crystal_wear">Crystal</label>
              <select class="form-select" name="wear[crystal]" id="f_crystal_wear">
                <option value="">–</option><option>None</option><option>Barely Visible</option><option>Noticeable</option><option>Obvious</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_case_back_wear">Case Back</label>
              <select class="form-select" name="wear[case_back]" id="f_case_back_wear">
                <option value="">–</option><option>None</option><option>Barely Visible</option><option>Noticeable</option><option>Obvious</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_band_wear">Band</label>
              <select class="form-select" name="wear[band]" id="f_band_wear">
                <option value="">–</option><option>None</option><option>Barely Visible</option><option>Noticeable</option><option>Obvious</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_serviced">Serviced?</label>
              <select class="form-select" name="service[serviced]" id="f_serviced">
                <option value="">–</option><option value="1">Yes</option><option value="0">No</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_service_date">Service Date</label>
              <input type="date" class="form-control" name="service[service_date]" id="f_service_date">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_serviced_by">Serviced By</label>
              <input type="text" class="form-control" name="service[serviced_by]" id="f_serviced_by" placeholder="In-house, manufacturer…">
            </div>
          </div>
        </div>
        <!-- /Wear -->

        <!-- Price -->
        <div class="col-12">
          <h5 class="mb-3">Price</h5>
          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-2">
              <label class="form-label" for="f_price_wire">Wire Price (USD)</label>
              <input type="number" class="form-control" name="price[wire]" id="f_price_wire" step="0.01" min="0">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="f_price_card">Non-Wire Price (USD)</label>
              <input type="number" class="form-control" name="price[card]" id="f_price_card" step="0.01" min="0">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="f_price_regular">Regular Price (USD)</label>
              <input type="number" class="form-control" name="price[regular]" id="f_price_regular" step="0.01" min="0">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="f_price_sale">Sale Price (USD)</label>
              <input type="number" class="form-control" name="price[sale]" id="f_price_sale" step="0.01" min="0">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="f_qty">Qty</label>
              <input type="number" class="form-control" name="price[quantity]" id="f_qty" value="1" min="0" step="1">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="f_negotiable">Price Negotiable?</label>
              <select class="form-select" name="price[negotiable]" id="f_negotiable">
                <option value="">–</option><option value="1">Yes</option><option value="0">No</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mb-3 align-items-end">
            <div class="col-md-2">
              <label class="form-label" for="f_wire_discount">Wire Discount</label>
              <input type="number" class="form-control" name="price[wire_discount]" id="f_wire_discount" step="0.01" min="0">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="f_card_discount">Non-Wire Discount</label>
              <input type="number" class="form-control" name="price[card_discount]" id="f_card_discount" step="0.01" min="0">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="f_var_for_pricing">Variable Code (for pricing logic)</label>
              <input type="text" class="form-control" name="price[var_code]" id="f_var_for_pricing" placeholder="Optional">
            </div>
          </div>
        </div>
        <!-- /Price -->

        <!-- Technical Specs -->
        <div class="col-12">
          <h5 class="mb-3">Technical Specifications</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_mvt_type">Movement Type</label>
              <input type="text" class="form-control" name="specs[movement_type]" id="f_mvt_type" value="<?= wl_h($cal_type) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_cal_ref">Caliber Ref #</label>
              <input type="text" class="form-control" name="specs[caliber_ref]" id="f_cal_ref" value="<?= wl_h($cal_ref) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_cal_diam">Caliber Diameter</label>
              <input type="text" class="form-control" name="specs[caliber_diameter]" id="f_cal_diam" value="<?= wl_h($cal_diam) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_pr">Power Reserve</label>
              <input type="text" class="form-control" name="specs[power_reserve]" id="f_pr" value="<?= wl_h($cal_pr) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label" for="f_freq">Frequency</label>
              <input type="text" class="form-control" name="specs[frequency]" id="f_freq" value="<?= wl_h($cal_freq) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_jewels">Jewels</label>
              <input type="text" class="form-control" name="specs[jewels]" id="f_jewels" value="<?= wl_h($cal_jewels) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label" for="f_case_mat">Case Material(s)</label>
              <input type="text" class="form-control" name="specs[case_material]" id="f_case_mat" value="<?= wl_h($case_mats_s) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_case_diam">Case Diameter</label>
              <input type="text" class="form-control" name="specs[case_diameter]" id="f_case_diam" value="<?= wl_h($case_diam) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label" for="f_lug">Lug Width</label>
              <input type="text" class="form-control" name="specs[lug_width]" id="f_lug" value="<?= wl_h($case_lug) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_crystal">Crystal</label>
              <input type="text" class="form-control" name="specs[crystal]" id="f_crystal" value="<?= wl_h($case_glass) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_caseback">Caseback</label>
              <input type="text" class="form-control" name="specs[caseback]" id="f_caseback" value="<?= wl_h($case_back) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_case_shape">Case Shape</label>
              <input type="text" class="form-control" name="specs[case_shape]" id="f_case_shape" value="<?= wl_h($case_shape) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label" for="f_dial_color">Dial Color</label>
              <input type="text" class="form-control" name="specs[dial_color]" id="f_dial_color" value="<?= wl_h($dial_color) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_dial_finish">Dial Finish</label>
              <input type="text" class="form-control" name="specs[dial_finish]" id="f_dial_finish" value="<?= wl_h($dial_finish) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_wr">Water Resistance</label>
              <input type="text" class="form-control" name="specs[water_resistance]" id="f_wr" value="<?= wl_h($wr) ?>">
            </div>
          </div>
        </div>
        <!-- /Technical Specs -->

        <!-- Images -->
        <div class="col-12">
          <h5 class="mb-3">Images</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-6">
              <label class="form-label" for="f_img_primary">Primary Image URL</label>
              <input type="url" class="form-control" name="media[image_primary]" id="f_img_primary" value="<?= wl_h($img_primary) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="f_img_urls">Additional Image URLs (one per line)</label>
              <textarea class="form-control" rows="3" name="media[image_urls]" id="f_img_urls"></textarea>
            </div>
          </div>
        </div>
        <!-- /Images -->

        <!-- WooCommerce -->
        <div class="col-12">
          <h5 class="mb-3">WooCommerce</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-6">
              <label class="form-label" for="f_title">Product Title (Store)</label>
              <input type="text" class="form-control" name="ident[title]" id="f_title" value="<?= wl_h($title ?: trim("$brand $family $ref")) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="f_subtitle">Subtitle / Addition to Title</label>
              <input type="text" class="form-control" name="ident[subtitle]" id="f_subtitle" placeholder="e.g., Complete Set, Grape Dial">
            </div>

            <div class="col-md-6">
              <label class="form-label" for="f_product_url">Product URL (Store)</label>
              <input type="url" class="form-control" name="ident[product_url]" id="f_product_url" placeholder="https://example.com/product/slug">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_woo_cat">Category</label>
              <input type="text" class="form-control" name="woo[category]" id="f_woo_cat" placeholder="e.g., Rolex">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_woo_tags">Tags</label>
              <input type="text" class="form-control" name="woo[tags]" id="f_woo_tags" placeholder="comma,separated,tags">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_woo_visibility">Visibility</label>
              <select class="form-select" name="woo[visibility]" id="f_woo_visibility">
                <option>Visible</option><option>Catalog</option><option>Search</option><option>Hidden</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_woo_status">Status</label>
              <select class="form-select" name="woo[status]" id="f_woo_status">
                <option>publish</option><option>draft</option><option>pending</option>
              </select>
            </div>
          </div>
        </div>
        <!-- /WooCommerce -->

        <!-- Chrono24 -->
        <div class="col-12">
          <h5 class="mb-3">Chrono24</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_c24_id">Article ID</label>
              <input type="text" class="form-control" name="c24[article_id]" id="f_c24_id">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_avail">Availability</label>
              <input type="text" class="form-control" name="c24[availability]" id="f_c24_avail" placeholder="e.g., In stock">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_handling">Handling Time (days)</label>
              <input type="number" class="form-control" name="c24[handling_time]" id="f_c24_handling" min="0">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_tax">Taxation Scheme</label>
              <select class="form-select" name="c24[taxation_scheme]" id="f_c24_tax">
                <option value="">–</option><option>margin</option><option>regular</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label" for="f_c24_condition">Condition (C24)</label>
              <select class="form-select" name="c24[condition]" id="f_c24_condition">
                <option value="">–</option><option>New</option><option>Unworn</option><option>Very good</option><option>Good</option><option>Fair</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_cert">Certification</label>
              <input type="text" class="form-control" name="c24[certification]" id="f_c24_cert">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="f_c24_desc">Description (Chrono24 “Comments”)</label>
              <textarea class="form-control" rows="3" name="c24[description]" id="f_c24_desc"></textarea>
            </div>

            <div class="col-md-3">
              <label class="form-label" for="f_c24_wdial">Wear: Dial</label>
              <select class="form-select" name="c24[wearlevel_dial]" id="f_c24_wdial">
                <option>none</option><option>slight signs of wear</option><option>moderate signs of wear</option><option>heavy signs of wear</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_wcase">Wear: Case</label>
              <select class="form-select" name="c24[wearlevel_case]" id="f_c24_wcase">
                <option>none</option><option>slight signs of wear</option><option>moderate signs of wear</option><option>heavy signs of wear</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_wbezel">Wear: Bezel</label>
              <select class="form-select" name="c24[wearlevel_bezel]" id="f_c24_wbezel">
                <option>none</option><option>slight signs of wear</option><option>moderate signs of wear</option><option>heavy signs of wear</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_wglass">Wear: Glass</label>
              <select class="form-select" name="c24[wearlevel_glass]" id="f_c24_wglass">
                <option>none</option><option>slight signs of wear</option><option>moderate signs of wear</option><option>heavy signs of wear</option>
              </select>
            </div>

            <!-- Mapped spec fields -->
            <div class="col-md-3">
              <label class="form-label" for="f_c24_case_material">Case Material</label>
              <input type="text" class="form-control" name="c24[case_material]" id="f_c24_case_material" value="<?= wl_h($case_mats_s) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_case_diameter">Case Diameter</label>
              <input type="text" class="form-control" name="c24[case_diameter]" id="f_c24_case_diameter" value="<?= wl_h($case_diam) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_crystal">Crystal</label>
              <input type="text" class="form-control" name="c24[crystal]" id="f_c24_crystal" value="<?= wl_h($case_glass) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_c24_dial_color">Dial Color</label>
              <input type="text" class="form-control" name="c24[dial_color]" id="f_c24_dial_color" value="<?= wl_h($dial_color) ?>">
            </div>
          </div>
        </div>
        <!-- /Chrono24 -->

        <!-- eBay -->
        <div class="col-12">
          <h5 class="mb-3">eBay Item Specifics</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label" for="f_eb_brand">Brand</label>
              <input type="text" class="form-control" name="ebay[brand]" id="f_eb_brand" value="<?= wl_h($brand) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_eb_model">Model</label>
              <input type="text" class="form-control" name="ebay[model]" id="f_eb_model" value="<?= wl_h(($family?:$title)) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_eb_ref">Reference Number</label>
              <input type="text" class="form-control" name="ebay[reference_number]" id="f_eb_ref" value="<?= wl_h($ref) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_eb_mvt">Movement</label>
              <input type="text" class="form-control" name="ebay[movement]" id="f_eb_mvt" value="<?= wl_h($cal_type) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label" for="f_eb_case_size">Case Size</label>
              <input type="text" class="form-control" name="ebay[case_size]" id="f_eb_case_size" value="<?= wl_h($case_diam) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_eb_case_mat">Case Material</label>
              <input type="text" class="form-control" name="ebay[case_material]" id="f_eb_case_mat" value="<?= wl_h($case_mats_s) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_eb_dial_color">Dial Color</label>
              <input type="text" class="form-control" name="ebay[dial_color]" id="f_eb_dial_color" value="<?= wl_h($dial_color) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_eb_display">Display</label>
              <input type="text" class="form-control" name="ebay[display]" id="f_eb_display" value="<?= wl_h(wl_val($w,'caliber.display')) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label" for="f_eb_condition">Condition (eBay)</label>
              <input type="text" class="form-control" name="ebay[condition]" id="f_eb_condition" placeholder="e.g., Pre-owned - Very Good">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_eb_warranty">Seller Warranty</label>
              <select class="form-select" name="ebay[seller_warranty]" id="f_eb_warranty">
                <option value="">–</option><option>Yes</option><option>No</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_eb_papers">With Papers</label>
              <select class="form-select" name="ebay[with_papers]" id="f_eb_papers">
                <option value="">–</option><option>Yes</option><option>No</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="f_eb_box">With Original Box/Packaging</label>
              <select class="form-select" name="ebay[with_box]" id="f_eb_box">
                <option value="">–</option><option>Yes</option><option>No</option>
              </select>
            </div>
          </div>
        </div>
        <!-- /eBay -->

        <!-- Submit -->
        <div class="col-12">
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" id="wl-save-draft">Save Draft (Local)</button>
            <button type="button" class="btn btn-outline-secondary" id="wl-clear">Clear</button>
          </div>
        </div>
        <!-- /Submit -->

      </div>
    </form>
  </div>
</div>

<script>
(function () {
  const $ = (id) => document.getElementById(id);

  // Key fields
  const fBrand = $('f_brand');
  const fFamily = $('f_family');
  const fRef = $('f_ref');
  const fTitle = $('f_title');
  const fGender = $('f_gender');
  const fYear = $('f_year');

  const fMvtType = $('f_mvt_type');
  const fCalRef = $('f_cal_ref');
  const fCalDiam = $('f_cal_diam');
  const fPR = $('f_pr');
  const fFreq = $('f_freq');
  const fJewels = $('f_jewels');

  const fCaseMat = $('f_case_mat');
  const fCaseDiam = $('f_case_diam');
  const fLug = $('f_lug');
  const fCrystal = $('f_crystal');
  const fCaseback = $('f_caseback');
  const fCaseShape = $('f_case_shape');

  const fDialColor = $('f_dial_color');
  const fDialFinish = $('f_dial_finish');
  const fWR = $('f_wr');

  const fImgPrimary = $('f_img_primary');

  const fWatchId = $('f_watch_id');
  const fVarCode = $('f_var_code');
  const fShipCode = $('f_ship_code');
  const fFullWatchId = $('f_full_watch_id');

  const fCompleteSet = $('f_complete_set');
  const accItems = Array.from(document.querySelectorAll('.acc-item'));

  // Helpers
  const pick = (obj, path, d='') =>
    path.split('.').reduce((o, k) => (o && o[k] != null ? o[k] : undefined), obj) ?? d;

  const normBrand = (s) => (s || '').trim().toLowerCase();

  function normalizeReferenceByBrand(brand, ref) {
    const b = normBrand(brand);
    let out = (ref || '').trim();
    if (b === 'rolex') {
      out = out.replace(/[\-\u2010-\u2015\u2212]\s*\d+\s*$/u, ''); // "114300-0001" -> "114300"
    }
    return out;
  }

  function applyRefNormalization() {
    if (!fRef) return;
    const brand = fBrand ? fBrand.value : '';
    const current = fRef.value || '';
    const normalized = normalizeReferenceByBrand(brand, current);
    if (normalized !== current) {
      fRef.value = normalized;
      fRef.dispatchEvent(new Event('input', { bubbles: true }));
      fRef.dispatchEvent(new Event('change', { bubbles: true }));
    }
  }

  function composeFullWatchId() {
    const a = (fWatchId?.value || '').trim();
    const b = (fVarCode?.value || '').trim();
    const c = (fShipCode?.value || '').trim();
    const d = b + c;
    const parts = [];
    if (a) parts.push(a);
    if (d) parts.push(d);
    fFullWatchId.value = parts.length ? parts.join('-') : '';
  }

  // Wire normalization
  if (fRef)   fRef.addEventListener('blur', applyRefNormalization);
  if (fBrand) fBrand.addEventListener('change', applyRefNormalization);

  // Watch ID composer
  [fWatchId, fVarCode, fShipCode].forEach(el => {
    if (el) el.addEventListener('input', composeFullWatchId);
  });

  // Accessories: Complete Set toggles all
  if (fCompleteSet) {
    fCompleteSet.addEventListener('change', () => {
      const val = fCompleteSet.value;
      if (val === '1') {
        accItems.forEach(chk => { chk.checked = true; });
      } else if (val === '0') {
        accItems.forEach(chk => { chk.checked = false; });
      }
    });
  }

  // Populate on watch:selected
  window.addEventListener('watch:selected', (e) => {
    const w = e.detail || {};

    if (fBrand)  fBrand.value  = pick(w, 'brand.name', '');
    if (fFamily) fFamily.value = pick(w, 'family.name', '');
    if (fRef)    fRef.value    = w.reference_number || '';
    if (fTitle) {
      const title = w.name || [pick(w, 'brand.name', ''), pick(w, 'family.name', '')].filter(Boolean).join(' · ');
      fTitle.value = title;
    }
    if (fGender) {
      fGender.value = (w.gender === 'M') ? 'Men' :
                      (w.gender === 'F') ? 'Women' :
                      (w.gender === 'X') ? 'Unisex' : '';
    }
    if (fYear) fYear.value = w.released || '';

    if (fMvtType)  fMvtType.value  = pick(w, 'caliber.type', '');
    if (fCalRef)   fCalRef.value   = pick(w, 'caliber.reference_number', '');
    if (fCalDiam)  fCalDiam.value  = pick(w, 'caliber.diameter', '');
    if (fPR)       fPR.value       = pick(w, 'caliber.powerreserve', '');
    if (fFreq)     fFreq.value     = pick(w, 'caliber.frequency', '');
    if (fJewels)   fJewels.value   = pick(w, 'caliber.jewels', '');

    const mats = pick(w, 'case.materials', []);
    if (fCaseMat)   fCaseMat.value   = Array.isArray(mats) ? mats.join(', ') : (mats || '');
    if (fCaseDiam)  fCaseDiam.value  = pick(w, 'case.diameter', '');
    if (fLug)       fLug.value       = pick(w, 'case.lugwidth', '');
    if (fCrystal)   fCrystal.value   = pick(w, 'case.glass', '');
    if (fCaseback)  fCaseback.value  = pick(w, 'case.back', '');
    if (fCaseShape) fCaseShape.value = pick(w, 'case.shape', '');

    if (fDialColor)  fDialColor.value  = pick(w, 'dial.color', '');
    if (fDialFinish) fDialFinish.value = pick(w, 'dial.finish', '');
    if (fWR)         fWR.value         = w.waterresistance || w.water_resistance || '';

    const img = (Array.isArray(w.images) && w.images.length ? w.images[0] : (w.thumb || ''));
    if (fImgPrimary) fImgPrimary.value = img || '';

    applyRefNormalization();
  });
})();
</script>
