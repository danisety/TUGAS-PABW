<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';

$users = require __DIR__ . '/users.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_valid(isset($_POST["csrf"]) && is_string($_POST["csrf"]) ? $_POST["csrf"] : null)) {
        http_response_code(403);
        exit("Token CSRF tidak valid. Permintaan ditolak.");
    }

    $username = trim((string)($_POST["username"] ?? ""));
    $password = (string)($_POST["password"] ?? "");
    $hash     = $users[$username] ?? "";

    if ($hash !== "" && password_verify($password, $hash)) {
        session_regenerate_id(true);          // ID sesi baru saat login
        $_SESSION["user"] = $username;
        header("Location: dasbor.php");
        exit;                                  // wajib setelah header Location
    }
    $error = "Username atau password salah";   // satu pesan untuk semua penyebab
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body  { font-family: Arial, sans-serif; max-width: 360px; margin: 3rem auto; }
    label { display: block; margin-top: 1rem; font-weight: bold; }
    input { width: 100%; padding: .4rem; box-sizing: border-box; }
    .galat { color: #b00020; }
  </style>
</head>
<body>
  <h1>Login</h1>
  <?php if ($error !== ""): ?>
    <p class="galat"><?= e($error) ?></p>
  <?php endif; ?>

  <form method="post" action="login.php">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($_POST["username"] ?? "") ?>">
    <label for="password">Password</label>
    <input type="password" id="password" name="password">
    <p><button type="submit">Masuk</button></p>
  </form>
</body>
</html>