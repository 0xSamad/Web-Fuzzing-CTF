<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<p>Trying: " . htmlspecialchars($_POST['username'] ?? '') . "</p>";
    exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>
  <form method="post">
    <input name="username" placeholder="username">
    <input type="submit">
  </form>
  <p>Maybe a backup file exists...</p>
</body>
</html>
