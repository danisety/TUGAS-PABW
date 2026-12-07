<?php
declare(strict_types=1);
require __DIR__ . '/helpers.php';

$nama = $email = $pesan = "";
$errors = [];
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim((string)($_POST["nama"]  ?? ""));
    $email = trim((string)($_POST["email"] ?? ""));
    $pesan = trim((string)($_POST["pesan"] ?? ""));

    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Format email tidak valid";
    }
    $sukses = $errors === [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kontak</title>
  <style>
    body  { font-family: Arial, sans-serif; max-width: 520px; margin: 2rem auto; }
    label { display: block; margin-top: 1rem; font-weight: bold; }
    input, textarea { width: 100%; padding: .4rem; box-sizing: border-box; }
    .galat  { color: #b00020; font-size: .9rem; }
    .sukses { background: #e6f4ea; border: 1px solid #2e7d32; padding: .6rem; }
  </style>
</head>
<body>
  <h1>Hubungi Kami</h1>

  <?php if ($sukses): ?>
    <div class="sukses">
      <p>Terima kasih, <?= e($nama) ?>! Pesan Anda sudah kami terima.</p>
      <p>Email: <?= e($email) ?></p>
      <p>Pesan: <?= e($pesan) ?></p>
    </div>
  <?php endif; ?>

  <form method="post" action="kontak.php" novalidate>
    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="<?= e($nama) ?>">
    <?php if (isset($errors["nama"])): ?>
      <span class="galat"><?= e($errors["nama"]) ?></span>
    <?php endif; ?>

    <label for="email">Email</label>
    <input type="text" id="email" name="email" value="<?= e($email) ?>">
    <?php if (isset($errors["email"])): ?>
      <span class="galat"><?= e($errors["email"]) ?></span>
    <?php endif; ?>

    <label for="pesan">Pesan</label>
    <textarea id="pesan" name="pesan" rows="4"><?= e($pesan) ?></textarea>

    <p><button type="submit">Kirim</button></p>
  </form>
</body>
</html>