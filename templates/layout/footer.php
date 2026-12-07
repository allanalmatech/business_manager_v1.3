<?php
$BASE_URL = $GLOBALS['BASE_URL'] ?? '';
$A = htmlspecialchars($BASE_URL) . '/assets';
$V = defined('APP_VERSION') ? rawurlencode((string)APP_VERSION) : '1';
?>
  <?php require_once dirname(__DIR__, 2) . '/includes/branding.php'; ?>
  <footer class="bm-credit" id="bmCredit">
    <span>&copy; <?= date('Y') ?> <?= htmlspecialchars(brand_name(), ENT_QUOTES, 'UTF-8') ?></span>
    <span class="bm-credit-dot" aria-hidden="true"></span>
    <span>Developed by <a href="<?= htmlspecialchars(BM_DEVELOPER['website']) ?>" target="_blank" rel="noopener">Alma Tech Labs Inc.</a></span>
  </footer>
  <script>
    // Sit under the page, inside the content column, whatever the page's own markup
    (function () { var f = document.getElementById('bmCredit'), c = document.querySelector('.app-content'); if (f && c) c.appendChild(f); })();
  </script>
  <div class="bm-toasts" id="bmToasts" role="status" aria-live="polite"></div>
  <link rel="stylesheet" href="<?= $A ?>/vendor/cropper/cropper.min.css">
  <script src="<?= $A ?>/vendor/cropper/cropper.min.js"></script>
  <script src="<?= $A ?>/js/ui.js?v=<?= $V ?>"></script>
  <script src="<?= $A ?>/js/sidebar.js?v=<?= $V ?>"></script>

  <?php if (!empty($extra_js)) : ?>
    <?php foreach ((array)$extra_js as $js): ?>
      <script src="<?= htmlspecialchars($BASE_URL . '/' . ltrim($js, '/')) ?>?v=<?= $V ?>"></script>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>
