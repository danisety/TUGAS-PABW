<?php
// form.php: tampilan form yang dipakai bersama tambah.php dan edit.php.
// Variabel yang harus ada: $judul, $tombol, $nilai, $errors, $id (boleh null).
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= e($judul) ?></title>
  <style>
    body  { font-family: Arial, sans-serif; max-width: 520px; margin: 2rem auto; }
    label { display: block; margin-top: 1rem; font-weight: bold; }
    input { width: 100%; padding: .4rem; box-sizing: border-box; }
    .galat { color: #b00020; font-size: .9rem; }
  </style>
</head>
<body>
  <h1><?= e($judul) ?></h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <?php if (isset($id)): ?>
      <input type="hidden" name="id" value="<?= (int) $id ?>">
    <?php endif; ?>

    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="<?= e($nilai["nama"]) ?>">
    <?php if (isset($errors["nama"])): ?><span class="galat"><?= e($errors["nama"]) ?></span><?php endif; ?>

    <label for="nim">NIM</label>
    <input type="text" id="nim" name="nim" value="<?= e($nilai["nim"]) ?>">
    <?php if (isset($errors["nim"])): ?><span class="galat"><?= e($errors["nim"]) ?></span><?php endif; ?>

    <label for="email">Email</label>
    <input type="text" id="email" name="email" value="<?= e($nilai["email"]) ?>">
    <?php if (isset($errors["email"])): ?><span class="galat"><?= e($errors["email"]) ?></span><?php endif; ?>

    <p><button type="submit"><?= e($tombol) ?></button> <a href="index.php">Batal</a></p>
  </form>
</body>
</html>