<?php
$challenges = [
    'Hidden Admin Panel' => 'challenge-1-hidden-admin/',
    'Broken AccessID Portal' => 'challenge-2-broken-accessid/panel.php?accessID=1',
    'Method Madness API' => 'challenge-3-method-madness/api.php',
    'The Forgotten Backup' => 'challenge-4-forgotten-backup/login.php',
    'Header Injection Playground' => 'challenge-5-header-injection/admin.php'
];
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Web Fuzzing CTF</title></head>
<body>
  <h1>Web Fuzzing CTF - Challenges</h1>
  <ul>
    <?php foreach ($challenges as $title => $path): ?>
      <li><a href="<?= htmlspecialchars($path) ?>"><?= htmlspecialchars($title) ?></a></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
