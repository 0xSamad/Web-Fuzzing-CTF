<?php
$headers = getallheaders();
$admin = strtolower($headers['X-Admin'] ?? '');

?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Header Auth</title></head>
<body>
  <h1>Admin Check</h1>
  <?php if ($admin === 'true'): ?>
    <pre>FLAG{header_admin_true}</pre>
  <?php else: ?>
    <p>Access denied. Try fuzzing header X-Admin.</p>
  <?php endif; ?>
</body>
</html>
