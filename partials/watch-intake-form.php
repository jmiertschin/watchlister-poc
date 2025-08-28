<?php
/**
 * WatchLister Intake / Listing Form (Bootstrap 5)
 * - Include this partial where you want the form to appear.
 * - Prefills from $watch (assoc array OR JSON string with the WatchBase structure).
 * - Namespaced field names so you can serialize cleanly.
 *
 * Expected $watch structure is like /v1/watch (sample provided):
 *   brand.name, family.name, reference_number, name, waterresistance,
 *   caliber.{type,reference_number,diameter,powerreserve,frequency,jewels},
 *   case.{materials,diameter,glass,back,shape,lugwidth},
 *   dial.{color,finish}, images[0], prices[] ...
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
<div class="col-md-4" id="formCol">
  <div class="section right-section bg-light">
    <form id="wl-intake-form" class="needs-validation" novalidate>
      <div class="row g-4">

        <!-- Identification & Marketing -->
        <div class="col-12">
          <h5 class="mb-3">Identification & Marketing</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label">Brand</label>
              <input type="text" class="form-control" name="ident[brand]" id="f_brand" value="<?= wl_h($brand) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Family / Model Line</label>
              <input type="text" class="form-control" name="ident[family]" id="f_family" value="<?= wl_h($family) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Reference Number</label>
              <input type="text" class="form-control" name="ident[reference]" id="f_ref" value="<?= wl_h($ref) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">SKU</label>
              <input type="text" class="form-control" name="ident[sku]" id="f_sku" value="<?= wl_h($ref) ?>">
            </div>


             <!-- Condition & Accessories (modeled on your paper intake card) -->
        <div class="col-12">
          <h5 class="mb-3">Condition & Accessories</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label">Condition Grade</label>
              <select class="form-select" name="condition[grade]" id="f_condition">
                <option value="">–</option>
                <option>New</option>
                <option>Unworn</option>
                <option>Used - Excellent</option>
                <option>Used - Very Good</option>
                <option>Used - Good</option>
                <option>Used - Fair</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Serviced?</label>
              <select class="form-select" name="condition[serviced]" id="f_serviced">
                <option value="">–</option>
                <option>Yes</option>
                <option>No</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Service Date</label>
              <input type="date" class="form-control" name="condition[service_date]" id="f_service_date">
            </div>
            <div class="col-md-3">
              <label class="form-label">Serviced By</label>
              <input type="text" class="form-control" name="condition[serviced_by]" id="f_serviced_by" placeholder="In-house, manufacturer…">
            </div>

            <div class="col-md-3">
              <label class="form-label">Max Wrist (in)</label>
              <input type="text" class="form-control" name="condition[max_wrist]" id="f_max_wrist" placeholder="e.g., 7.75">
            </div>
            <div class="col-md-3">
              <label class="form-label">Links Included (#)</label>
              <input type="number" class="form-control" name="condition[links]" id="f_links" min="0" step="1">
            </div>
            <div class="col-md-6">
              <label class="form-label">Photog / Listing Notes</label>
              <input type="text" class="form-control" name="condition[notes]" id="f_notes" placeholder="Highlights, defects to show, etc.">
            </div>

            <div class="col-12">
              <label class="form-label">Accessories</label>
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
                        <input class="form-check-input" type="checkbox" value="1" id="acc_<?= $k ?>" name="accessories[<?= $k ?>]">
                        <label class="form-check-label" for="acc_<?= $k ?>"><?= wl_h($label) ?></label>
                      </div>
                    </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>


            <div class="col-md-6">
              <label class="form-label">Product Title (Store)</label>
              <input type="text" class="form-control" name="ident[title]" id="f_title" value="<?= wl_h($title ?: trim("$brand $family $ref")) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Subtitle / Addition to Title</label>
              <input type="text" class="form-control" name="ident[subtitle]" id="f_subtitle" placeholder="e.g., Complete Set, Grape Dial">
            </div>

            <div class="col-md-3">
              <label class="form-label">Gender</label>
              <select class="form-select" name="ident[gender]" id="f_gender">
                <?php
                  $gmap = ['M'=>'Men','F'=>'Women','X'=>'Unisex',''=>'–'];
                  $sel = $gmap[$gender] ?? '';
                ?>
                <option value="">–</option>
                <option <?= $sel==='Men'?'selected':'' ?>>Men</option>
                <option <?= $sel==='Women'?'selected':'' ?>>Women</option>
                <option <?= $sel==='Unisex'?'selected':'' ?>>Unisex</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Year</label>
              <input type="text" class="form-control" name="ident[year]" id="f_year" value="<?= wl_h($released) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Product URL (Store)</label>
              <input type="url" class="form-control" name="ident[product_url]" id="f_product_url" placeholder="https://example.com/product/slug">
            </div>
          </div>
        </div>

        <!-- Technical Specs -->
        <div class="col-12">
          <h5 class="mb-3">Technical Specifications</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label">Movement Type</label>
              <input type="text" class="form-control" name="specs[movement_type]" id="f_mvt_type" value="<?= wl_h($cal_type) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Caliber Ref #</label>
              <input type="text" class="form-control" name="specs[caliber_ref]" id="f_cal_ref" value="<?= wl_h($cal_ref) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Caliber Diameter</label>
              <input type="text" class="form-control" name="specs[caliber_diameter]" id="f_cal_diam" value="<?= wl_h($cal_diam) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Power Reserve</label>
              <input type="text" class="form-control" name="specs[power_reserve]" id="f_pr" value="<?= wl_h($cal_pr) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label">Frequency</label>
              <input type="text" class="form-control" name="specs[frequency]" id="f_freq" value="<?= wl_h($cal_freq) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Jewels</label>
              <input type="text" class="form-control" name="specs[jewels]" id="f_jewels" value="<?= wl_h($cal_jewels) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label">Case Material(s)</label>
              <input type="text" class="form-control" name="specs[case_material]" id="f_case_mat" value="<?= wl_h($case_mats_s) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Case Diameter</label>
              <input type="text" class="form-control" name="specs[case_diameter]" id="f_case_diam" value="<?= wl_h($case_diam) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label">Lug Width</label>
              <input type="text" class="form-control" name="specs[lug_width]" id="f_lug" value="<?= wl_h($case_lug) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Crystal</label>
              <input type="text" class="form-control" name="specs[crystal]" id="f_crystal" value="<?= wl_h($case_glass) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Caseback</label>
              <input type="text" class="form-control" name="specs[caseback]" id="f_caseback" value="<?= wl_h($case_back) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Case Shape</label>
              <input type="text" class="form-control" name="specs[case_shape]" id="f_case_shape" value="<?= wl_h($case_shape) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label">Dial Color</label>
              <input type="text" class="form-control" name="specs[dial_color]" id="f_dial_color" value="<?= wl_h($dial_color) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Dial Finish</label>
              <input type="text" class="form-control" name="specs[dial_finish]" id="f_dial_finish" value="<?= wl_h($dial_finish) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Water Resistance</label>
              <input type="text" class="form-control" name="specs[water_resistance]" id="f_wr" value="<?= wl_h($wr) ?>">
            </div>
          </div>
        </div>

        <!-- Pricing & Sales -->
        <div class="col-12">
          <h5 class="mb-3">Pricing & Sales</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-2">
              <label class="form-label">Regular Price (USD)</label>
              <input type="number" class="form-control" name="price[regular]" id="f_price_regular" step="0.01">
            </div>
            <div class="col-md-2">
              <label class="form-label">Sale Price (USD)</label>
              <input type="number" class="form-control" name="price[sale]" id="f_price_sale" step="0.01">
            </div>
            <div class="col-md-2">
              <label class="form-label">Wire Price</label>
              <input type="number" class="form-control" name="price[wire]" id="f_price_wire" step="0.01">
            </div>
            <div class="col-md-2">
              <label class="form-label">Card Price</label>
              <input type="number" class="form-control" name="price[card]" id="f_price_card" step="0.01">
            </div>
            <div class="col-md-2">
              <label class="form-label">Qty</label>
              <input type="number" class="form-control" name="price[quantity]" id="f_qty" value="1" min="0" step="1">
            </div>
            <div class="col-md-2">
              <label class="form-label">Price Negotiable?</label>
              <select class="form-select" name="price[negotiable]" id="f_negotiable">
                <option value="">–</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Images -->
        <div class="col-12">
          <h5 class="mb-3">Images</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-6">
              <label class="form-label">Primary Image URL</label>
              <input type="url" class="form-control" name="media[image_primary]" id="f_img_primary" value="<?= wl_h($img_primary) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Additional Image URLs (one per line)</label>
              <textarea class="form-control" rows="3" name="media[image_urls]" id="f_img_urls"></textarea>
            </div>
          </div>
        </div>

        <!-- Channel: WooCommerce (minimal) -->
        <div class="col-12">
          <h5 class="mb-3">WooCommerce</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-6">
              <label class="form-label">Short Description (excerpt)</label>
              <textarea class="form-control" rows="3" name="woo[short_description]" id="f_woo_short"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Full Description</label>
              <textarea class="form-control" rows="3" name="woo[description]" id="f_woo_desc"><?= wl_h(wl_val($w,'description')) ?></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">Category</label>
              <input type="text" class="form-control" name="woo[category]" id="f_woo_cat" placeholder="e.g., Rolex">
            </div>
            <div class="col-md-3">
              <label class="form-label">Tags</label>
              <input type="text" class="form-control" name="woo[tags]" id="f_woo_tags" placeholder="comma,separated,tags">
            </div>
            <div class="col-md-3">
              <label class="form-label">Visibility</label>
              <select class="form-select" name="woo[visibility]" id="f_woo_visibility">
                <option>Visible</option>
                <option>Catalog</option>
                <option>Search</option>
                <option>Hidden</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="woo[status]" id="f_woo_status">
                <option>publish</option>
                <option>draft</option>
                <option>pending</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Channel: Chrono24 (fields aligned with their XML) -->
        <div class="col-12">
          <h5 class="mb-3">Chrono24</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label">Article ID</label>
              <input type="text" class="form-control" name="c24[article_id]" id="f_c24_id">
            </div>
            <div class="col-md-3">
              <label class="form-label">Availability</label>
              <input type="text" class="form-control" name="c24[availability]" id="f_c24_avail" placeholder="e.g., In stock">
            </div>
            <div class="col-md-3">
              <label class="form-label">Handling Time (days)</label>
              <input type="number" class="form-control" name="c24[handling_time]" id="f_c24_handling" min="0">
            </div>
            <div class="col-md-3">
              <label class="form-label">Taxation Scheme</label>
              <select class="form-select" name="c24[taxation_scheme]" id="f_c24_tax">
                <option value="">–</option>
                <option>margin</option>
                <option>regular</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label">Condition (C24)</label>
              <select class="form-select" name="c24[condition]" id="f_c24_condition">
                <option value="">–</option>
                <option>New</option>
                <option>Unworn</option>
                <option>Very good</option>
                <option>Good</option>
                <option>Fair</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Certification</label>
              <input type="text" class="form-control" name="c24[certification]" id="f_c24_cert">
            </div>
            <div class="col-md-6">
              <label class="form-label">Description (Chrono24 “Comments”)</label>
              <textarea class="form-control" rows="3" name="c24[description]" id="f_c24_desc"></textarea>
            </div>

            <div class="col-md-3">
              <label class="form-label">Wear: Dial</label>
              <select class="form-select" name="c24[wearlevel_dial]" id="f_c24_wdial">
                <option>none</option><option>slight signs of wear</option><option>moderate signs of wear</option><option>heavy signs of wear</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Wear: Case</label>
              <select class="form-select" name="c24[wearlevel_case]" id="f_c24_wcase">
                <option>none</option><option>slight signs of wear</option><option>moderate signs of wear</option><option>heavy signs of wear</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Wear: Bezel</label>
              <select class="form-select" name="c24[wearlevel_bezel]" id="f_c24_wbezel">
                <option>none</option><option>slight signs of wear</option><option>moderate signs of wear</option><option>heavy signs of wear</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Wear: Glass</label>
              <select class="form-select" name="c24[wearlevel_glass]" id="f_c24_wglass">
                <option>none</option><option>slight signs of wear</option><option>moderate signs of wear</option><option>heavy signs of wear</option>
              </select>
            </div>

            <!-- A few mapped spec fields Chrono24 expects -->
            <div class="col-md-3">
              <label class="form-label">Case Material</label>
              <input type="text" class="form-control" name="c24[case_material]" id="f_c24_case_material" value="<?= wl_h($case_mats_s) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Case Diameter</label>
              <input type="text" class="form-control" name="c24[case_diameter]" id="f_c24_case_diameter" value="<?= wl_h($case_diam) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Crystal</label>
              <input type="text" class="form-control" name="c24[crystal]" id="f_c24_crystal" value="<?= wl_h($case_glass) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Dial Color</label>
              <input type="text" class="form-control" name="c24[dial_color]" id="f_c24_dial_color" value="<?= wl_h($dial_color) ?>">
            </div>
          </div>
          <div class="form-text">
            This section mirrors Chrono24’s XML structure (basic info, signs of wear, caliber, case, bracelet, miscellaneous, images). :contentReference[oaicite:3]{index=3}
          </div>
        </div>

        <!-- Channel: eBay Item Specifics (subset) -->
        <div class="col-12">
          <h5 class="mb-3">eBay Item Specifics</h5>
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label">Brand</label>
              <input type="text" class="form-control" name="ebay[brand]" id="f_eb_brand" value="<?= wl_h($brand) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Model</label>
              <input type="text" class="form-control" name="ebay[model]" id="f_eb_model" value="<?= wl_h(($family?:$title)) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Reference Number</label>
              <input type="text" class="form-control" name="ebay[reference_number]" id="f_eb_ref" value="<?= wl_h($ref) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Movement</label>
              <input type="text" class="form-control" name="ebay[movement]" id="f_eb_mvt" value="<?= wl_h($cal_type) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label">Case Size</label>
              <input type="text" class="form-control" name="ebay[case_size]" id="f_eb_case_size" value="<?= wl_h($case_diam) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Case Material</label>
              <input type="text" class="form-control" name="ebay[case_material]" id="f_eb_case_mat" value="<?= wl_h($case_mats_s) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Dial Color</label>
              <input type="text" class="form-control" name="ebay[dial_color]" id="f_eb_dial_color" value="<?= wl_h($dial_color) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Display</label>
              <input type="text" class="form-control" name="ebay[display]" id="f_eb_display" value="<?= wl_h(wl_val($w,'caliber.display')) ?>">
            </div>

            <div class="col-md-3">
              <label class="form-label">Condition (eBay)</label>
              <input type="text" class="form-control" name="ebay[condition]" id="f_eb_condition" placeholder="e.g., Pre-owned - Very Good">
            </div>
            <div class="col-md-3">
              <label class="form-label">Seller Warranty</label>
              <select class="form-select" name="ebay[seller_warranty]" id="f_eb_warranty">
                <option value="">–</option><option>Yes</option><option>No</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">With Papers</label>
              <select class="form-select" name="ebay[with_papers]" id="f_eb_papers">
                <option value="">–</option><option>Yes</option><option>No</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">With Original Box/Packaging</label>
              <select class="form-select" name="ebay[with_box]" id="f_eb_box">
                <option value="">–</option><option>Yes</option><option>No</option>
              </select>
            </div>
          </div>
          <div class="form-text">
            Fields reflect common “Item specifics” seen on eBay watch listings (condition, with box/papers, case size/material, movement, etc.). :contentReference[oaicite:4]{index=4}
          </div>
        </div>

        <!-- Submit row (you’ll likely AJAX this to build WC product / C24 XML / eBay payload) -->
        <div class="col-12">
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" id="wl-save-draft">Save Draft (Local)</button>
            <button type="button" class="btn btn-outline-secondary" id="wl-clear">Clear</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
// Optional: listen for the selection event from your modal code
// (in renderDetails(w), after "Use this watch", dispatch: window.dispatchEvent(new CustomEvent('watch:selected',{detail:w}));)
window.addEventListener('watch:selected', (e) => {
  const w = e.detail || {};
  const $ = (id) => document.getElementById(id);
  const pick = (obj, path, d='') => path.split('.').reduce((o,k)=>o&&o[k]!=null?o[k]:undefined, obj) ?? d;

  // Identity
  $('f_brand').value      = pick(w,'brand.name','');
  $('f_family').value     = pick(w,'family.name','');
  $('f_ref').value        = w.reference_number || '';
  $('f_sku').value        = w.reference_number || '';
  const title = w.name || [pick(w,'brand.name',''), pick(w,'family.name','')].filter(Boolean).join(' · ');
  $('f_title').value      = title;
  $('f_gender').value     = (w.gender==='M')?'Men':(w.gender==='F')?'Women':(w.gender==='X')?'Unisex':'';
  $('f_year').value       = w.released || '';

  // Specs
  $('f_mvt_type').value   = pick(w,'caliber.type','');
  $('f_cal_ref').value    = pick(w,'caliber.reference_number','');
  $('f_cal_diam').value   = pick(w,'caliber.diameter','');
  $('f_pr').value         = pick(w,'caliber.powerreserve','');
  $('f_freq').value       = pick(w,'caliber.frequency','');
  $('f_jewels').value     = pick(w,'caliber.jewels','');

  const mats = pick(w,'case.materials',[]);
  $('f_case_mat').value   = Array.isArray(mats)?mats.join(', '):(mats||'');
  $('f_case_diam').value  = pick(w,'case.diameter','');
  $('f_lug').value        = pick(w,'case.lugwidth','');
  $('f_crystal').value    = pick(w,'case.glass','');
  $('f_caseback').value   = pick(w,'case.back','');
  $('f_case_shape').value = pick(w,'case.shape','');
  $('f_dial_color').value = pick(w,'dial.color','');
  $('f_dial_finish').value= pick(w,'dial.finish','');
  $('f_wr').value         = w.waterresistance || w.water_resistance || '';

  // Media
  const img = (Array.isArray(w.images)&&w.images.length?w.images[0]:(w.thumb||''));
  $('f_img_primary').value = img || '';
});
</script>
