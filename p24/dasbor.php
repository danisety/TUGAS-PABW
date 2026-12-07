<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';
require_login();      // tanpa login, dialihkan ke login.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dasbor</title>
  <style>body { font-family: Arial, sans-serif; max-width: 520px; margin: 3rem auto; }</style>
</head>
<body>
  <h1>Dasbor</h1>
  <p>Selamat datang, <strong><?= e((string)$_SESSION["user"]) ?></strong>! Halaman ini hanya terbuka setelah login.</p>

  <form method="post" action="logout.php">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <button type="submit">Logout</button>
  </form>
</body>
</html>