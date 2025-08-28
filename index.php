<?php
define('POC_LOADED', true);
require __DIR__ . '/config.php';

session_start();
if (empty($_SESSION['poc_nonce'])) {
    $_SESSION['poc_nonce'] = bin2hex(random_bytes(16));
}
$nonce = $_SESSION['poc_nonce'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>WatchLister – POC Search</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Tom Select CSS (for combo box) -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

<!-- Your custom overrides -->
<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-secondary">


<?php include __DIR__ . '/partials/header.php'; ?>
  

<div class="container-fluid p-4">
  <div class="row g-4">
    
    <?php 
    include __DIR__ . '/partials/search-elements.php';
    $watch = []; // start blank
    include __DIR__ . '/partials/watch-intake-form.php';
    ?>

  </div><!-- /.row -->
</div><!-- /.container-fluid -->

<?php include __DIR__ . '/partials/modal.php'; ?>


<script>
  window.POC = {
    nonce: <?php echo json_encode($nonce); ?>,
    endpoints: {
      search:  'api.php?action=search&nonce=<?php echo urlencode($nonce); ?>',
      watch:   'api.php?action=watch&nonce=<?php echo urlencode($nonce); ?>',
      brands:  'api.php?action=brands&nonce=<?php echo urlencode($nonce); ?>',
      families:'api.php?action=families&nonce=<?php echo urlencode($nonce); ?>',
      watches: 'api.php?action=watches&nonce=<?php echo urlencode($nonce); ?>'
    }
  };
</script>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Tom Select js (for combo box) -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<script src="assets/js/app.js"></script>
<script src="assets/js/chatgpt.js"></script>

</body>
</html>
