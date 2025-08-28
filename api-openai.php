<?php
// api-openai.php
define('POC_LOADED', true);

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/poc-error.log');

require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

// ---- Route logging
error_log(" ");
error_log("[OpenAI API Router] HIT: " . ($_GET['action'] ?? 'none') . " " . ($_SERVER['REQUEST_METHOD'] ?? 'CLI'));
error_log("-----");

$action = $_GET['action'] ?? '';

// Health check
if ($action === 'ping') {
    echo json_encode(['success'=>true,'message'=>'api-openai.php is reachable']);
    exit;
}

// Key present?
if (!defined('OPENAI_API_KEY') || !OPENAI_API_KEY) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'OPENAI_API_KEY missing in config.php']);
    exit;
}

// Only action supported for now
if ($action !== 'gpt_search') {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Invalid action']);
    exit;
}

// Enforce POST for gpt_search
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'message'=>'Use POST for gpt_search']);
    exit;
}

// Read JSON body safely
$raw = file_get_contents('php://input');
error_log("[OpenAI API Router] Raw body length: " . strlen((string)$raw));
$payload = json_decode($raw, true);

if (!$payload || !is_array($payload)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Body must be JSON with { q: \"...\" }']);
    exit;
}

$query = trim((string)($payload['q'] ?? ''));
if ($query === '') {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Missing query q']);
    exit;
}

// Choose model (override in config.php if desired)
$model = defined('OPENAI_MODEL') ? OPENAI_MODEL : 'gpt-4o-mini';

/**
 * STRICT JSON Schema
 * - additionalProperties:false everywhere
 * - required lists include ALL keys per object
 * The model can output empty strings/arrays for unknowns.
 */
$schema = [
  'type' => 'object',
  'properties' => [
    'candidates' => [
      'type' => 'array',
      'items' => [
        'type' => 'object',
        'properties' => [
          'id'     => ['type'=>'string'],
          'brand'  => ['type'=>'string'],
          'family' => ['type'=>'string'],
          'name'   => ['type'=>'string'],
          'refnr'  => ['type'=>'string'],
          'thumb'  => ['type'=>'string'],
          'caliber'=> [
            'type'=>'object',
            'properties'=>[
              'type'=>['type'=>'string'],
              'name'=>['type'=>'string'],
              'reference'=>['type'=>'string'],
              'diameter'=>['type'=>'string'],
              'power_reserve'=>['type'=>'string'],
              'frequency'=>['type'=>'string'],
              'jewels'=>['type'=>'string'],
              'display'=>['type'=>'string'],
            ],
            // ALL keys required for strict schema
            'required'=>[
              'type','name','reference','diameter','power_reserve','frequency','jewels','display'
            ],
            'additionalProperties'=>false
          ],
          'case'=>[
            'type'=>'object',
            'properties'=>[
              'materials'=>['type'=>'array','items'=>['type'=>'string']],
              'diameter'=>['type'=>'string'],
              'lugwidth'=>['type'=>'string'],
              'glass'=>['type'=>'string'],
              'back'=>['type'=>'string'],
              'shape'=>['type'=>'string'],
              'water_resistance'=>['type'=>'string'],
            ],
            'required'=>[
              'materials','diameter','lugwidth','glass','back','shape','water_resistance'
            ],
            'additionalProperties'=>false
          ],
          'dial'=>[
            'type'=>'object',
            'properties'=>[
              'color'=>['type'=>'string'],
              'finish'=>['type'=>'string'],
            ],
            'required'=>['color','finish'],
            'additionalProperties'=>false
          ],
          'images'=>['type'=>'array','items'=>['type'=>'string']],
          'year'=>['type'=>'string'],
        ],
        // Candidate object must list ALL keys in properties as required (strict)
        'required'=>[
          'id','brand','family','name','refnr','thumb','caliber','case','dial','images','year'
        ],
        'additionalProperties'=>false
      ]
    ],
    'notes'=>['type'=>'string']
  ],
  // Root must list all keys in properties as required (strict)
  'required'=>['candidates','notes'],
  'additionalProperties'=>false
];

$system = "You are a watch data assistant for a dealer. Return concise, factual candidates. Do not invent image URLs.";
$user   = 'Find candidate watches for the description below. Return 1–8 options using the provided JSON schema only.' . "\n\n" .
          'Query: "' . $query . '"' . "\n\n" .
          "Rules:\n- Prefer official names and references.\n- Include movement type and case/dial highlights when known.\n- If unsure about an image URL, leave it empty (use empty string).";

// ---- Build Chat Completions payload with Structured Outputs
$payload = [
    'model' => $model,
    'messages' => [
        ['role' => 'system', 'content' => $system],
        ['role' => 'user',   'content' => $user],
    ],
    'response_format' => [
        'type' => 'json_schema',
        'json_schema' => [
            'name'   => 'WatchCandidates',
            'schema' => $schema,
            'strict' => true
        ]
    ],
    'temperature' => 0.2,
    // 'max_tokens' => 1200,
];

// ---- Perform request
try {
    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . OPENAI_API_KEY
        ],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 45,
    ]);

    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    error_log("[OpenAI HTTP] code=$code err=" . ($err ?: ''));

    if ($code < 200 || $code >= 300) {
        error_log("[OpenAI RAW ERROR] " . substr((string)$resp, 0, 800));
        echo json_encode([
            'success' => false,
            'message' => 'OpenAI HTTP ' . $code,
            'error'   => json_decode($resp, true) ?: $resp
        ]);
        exit;
    }
    if ($err) {
        echo json_encode(['success'=>false,'message'=>'OpenAI request failed','error'=>$err]);
        exit;
    }
    if (!$resp) {
        echo json_encode(['success'=>false,'message'=>'Empty response from OpenAI']);
        exit;
    }

    // Parse chat.completions response
    $data = json_decode($resp, true);
    if (!$data) {
        error_log("[OpenAI RAW SNIPPET] " . substr($resp, 0, 400));
        echo json_encode(['success'=>false,'message'=>'Non-JSON response from OpenAI']);
        exit;
    }

    $content = $data['choices'][0]['message']['content'] ?? '';
    $jsonPayload = $content ? json_decode($content, true) : null;

    if (!$jsonPayload || !isset($jsonPayload['candidates'])) {
        $keys = implode(',', array_keys($data));
        error_log("[OpenAI PARSE] Missing candidates. Top keys: $keys");
        echo json_encode(['success'=>true,'results'=>[], 'notes'=>'No structured candidates found']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'results' => $jsonPayload['candidates'],
        'notes'   => $jsonPayload['notes'] ?? ''
    ]);
} catch (Throwable $t) {
    error_log("[OpenAI EXCEPTION] " . $t->getMessage());
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Server error','details'=>$t->getMessage()]);
}
