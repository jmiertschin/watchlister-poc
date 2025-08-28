<?php
define('POC_LOADED', true);

// Log PHP errors to poc-error.log (instead of showing them in the browser)
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/poc-error.log');

require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$action = isset($_GET['action']) ? $_GET['action'] : '';
$nonce  = isset($_GET['nonce'])  ? $_GET['nonce']  : '';

session_start();
if (empty($_SESSION['poc_nonce'])) $_SESSION['poc_nonce'] = bin2hex(random_bytes(16));
if ($nonce !== $_SESSION['poc_nonce']) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid session.']);
    exit;
}

if (!WB_API_KEY || WB_API_KEY === 'YOUR_WATCHBASE_API_KEY_HERE') {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'API key not configured in config.php.']);
    exit;
}

try {
    switch ($action) {
        case 'search': {
            $q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
            if ($q === '') { echo json_encode(['success' => true, 'results' => []]); exit; }
            $data = wb_get('SEARCH', WB_ENDPOINT_SEARCH_REFNR, ['q' => $q], WB_CACHE_TTL_SEARCH);
            $out = normalize_results_list($data);
            echo json_encode(['success' => true, 'results' => $out]); exit;
        }
        case 'watch': {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if ($id <= 0) { http_response_code(400); echo json_encode(['success' => false, 'message' => 'Invalid ID']); exit; }
            $data = wb_get('WATCH', WB_ENDPOINT_WATCH, ['id' => $id], WB_CACHE_TTL_WATCH);
            echo json_encode(['success' => true, 'watch' => $data['watch'] ?? $data]); exit;
        }
        case 'brands': {
            $data = wb_get('BRANDS', WB_ENDPOINT_BRANDS, [], 24 * 3600);
            // Normalize: id, name
            $brands = array_map(function($b){
                return ['id' => $b['id'] ?? null, 'name' => $b['name'] ?? ''];
            }, (array)($data['brands'] ?? $data));
            echo json_encode(['success' => true, 'brands' => $brands]); exit;
        }
        case 'families': {
            $brand_id = isset($_GET['brand']) ? (int)$_GET['brand'] : 0;
            if ($brand_id <= 0) { http_response_code(400); echo json_encode(['success' => false, 'message' => 'Invalid brand']); exit; }

            // Try common parameter names: 'brand' first, then 'brand_id'
            $data = wb_get('FAMILIES', WB_ENDPOINT_FAMILIES, ['brand' => $brand_id], 24 * 3600);

            // If no families key or empty, retry with 'brand_id'
            $families_raw = $data['families'] ?? null;
            if (!is_array($families_raw) || !count($families_raw)) {
                $data_alt = wb_get('FAMILIES', WB_ENDPOINT_FAMILIES, ['brand-id' => $brand_id], 24 * 3600);
                // Prefer a non-empty families array from either response
                $families_raw = (isset($data_alt['families']) && is_array($data_alt['families']) && count($data_alt['families']))
                                ? $data_alt['families']
                                : ($families_raw ?? []);
                // If still empty, try accepting the entire payload as the families array
                if (!count($families_raw) && is_array($data_alt) && isset($data_alt[0])) {
                    $families_raw = $data_alt;
                } elseif (!count($families_raw) && is_array($data) && isset($data[0])) {
                    $families_raw = $data;
                }
            }

            // Normalize: id, name
            $families = array_map(function($f){
                return [
                    'id'   => isset($f['id']) ? (int)$f['id'] : null,
                    'name' => isset($f['name']) ? (string)$f['name'] : '',
                ];
            }, (array)$families_raw);

            echo json_encode([
                'success'  => true,
                'families' => $families,
                'debug'  => ['got' => $data, 'fallback' => isset($data_alt) ? $data_alt : null], // uncomment temporarily if needed
            ]);
            exit;
        }
        case 'watches': {
            $brand_id  = isset($_GET['brand'])  ? (int)$_GET['brand']  : 0;
            $family_id = isset($_GET['family']) ? (int)$_GET['family'] : 0;
            if ($brand_id <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid brand']);
                exit;
            }

            // Use brand-id as required by WatchBase
            $args = ['brand-id' => $brand_id];

            // If your account/doc requires family-id instead of family, change the key here:
            if ($family_id > 0) {
                $args['family-id'] = $family_id; // or $args['family-id'] = $family_id;
            }

            $data = wb_get('WATCHES', WB_ENDPOINT_WATCHES, $args, 6 * 3600);

            $out  = normalize_results_list($data);

            // Optional: echo the resolved upstream URL for debugging
            // echo json_encode(['success' => true, 'results' => $out, 'debug_url' => /* $url from wb_get */]); exit;

            echo json_encode(['success' => true, 'results' => $out]);
            exit;
        }
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Unknown action']); exit;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error', 'details' => $e->getMessage()]);
    exit;
}

/** ---------- Helpers ---------- */

function normalize_results_list($data) {
    $out = [];
    $watches = isset($data['watches']) ? (array)$data['watches'] : [];
    foreach ($watches as $w) {
        $out[] = [
            'id'     => $w['id']            ?? null,
            'refnr'  => $w['refnr']         ?? '',
            'name'   => $w['name']          ?? '',
            'brand'  => $w['brand']['name'] ?? '',
            'family' => $w['family']['name']?? '',
            'thumb'  => $w['thumb']         ?? '',
        ];
    }
    return $out;
}

function wb_get($type, $endpoint, array $params, $ttl) {
    $params = array_merge(['key' => WB_API_KEY, 'format' => 'json'], $params);
    $url = rtrim(WB_BASE_URL, '/') . '/' . ltrim($endpoint, '/');
    $url .= '?' . http_build_query($params);
    
    error_log(" ");
    error_log("[WatchBase Request] $url");
    error_log(" ");
    error_log("-----");

    $cacheKey  = strtolower($type) . '_' . md5($url);
    $cacheFile = POC_CACHE_DIR . '/' . $cacheKey . '.json';

    if (is_file($cacheFile) && (time() - filemtime($cacheFile) < $ttl)) {
        $raw = file_get_contents($cacheFile);
        $json = json_decode($raw, true);
        if (is_array($json)) return $json;
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 12,
        CURLOPT_MAXREDIRS      => 4,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_USERAGENT      => 'WatchLister-POC/1.1',
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($body === false) throw new RuntimeException('cURL error: ' . $err);
    if ($code < 200 || $code >= 300) throw new RuntimeException('API HTTP ' . $code . ' response');

    $json = json_decode($body, true);
    if (!is_array($json)) throw new RuntimeException('Invalid JSON from API.');

    @file_put_contents($cacheFile, json_encode($json), LOCK_EX);
    return $json;
}
