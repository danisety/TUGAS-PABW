<?php
// form.php: tampilan form bersama untuk tambah.php dan edit.php.
// Variabel: $judulHalaman, $tombol, $nilai, $errors, $id (boleh tidak ada).
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= e($judulHalaman) ?></title>
  <style>
    body  { font-family: Arial, sans-serif; max-width: 560px; margin: 2rem auto; }
    label { display: block; margin-top: 1rem; font-weight: bold; }
    input, select, textarea { width: 100%; padding: .4rem; box-sizing: border-box; }
    .galat { color: #b00020; font-size: .9rem; }
  </style>
</head>
<body>
  <h1><?= e($judulHalaman) ?></h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <?php if (isset($id)): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif; ?>

    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" value="<?= e($nilai["judul"]) ?>">
    <?php if (isset($errors["judul"])): ?><span class="galat"><?= e($errors["judul"]) ?></span><?php endif; ?>

    <label for="kategori">Kategori</label>
    <select id="kategori" name="kategori">
      <option value="">-- pilih --</option>
      <?php foreach (KATEGORI_MATERI as $k): ?>
        <option value="<?= e($k) ?>" <?= $nilai["kategori"] === $k ? "selected" : "" ?>><?= e($k) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errors["kategori"])): ?><span class="galat"><?= e($errors["kategori"]) ?></span><?php endif; ?>

    <label for="isi">Isi materi</label>
    <textarea id="isi" name="isi" rows="5"><?= e($nilai["isi"]) ?></textarea>
    <?php if (isset($errors["isi"])): ?><span class="galat"><?= e($errors["isi"]) ?></span><?php endif; ?>

    <label for="gambar">Nama berkas gambar (boleh kosong)</label>
    <input type="text" id="gambar" name="gambar" value="<?= e($nilai["gambar"]) ?>">
    <?php if (isset($errors["gambar"])): ?><span class="galat"><?= e($errors["gambar"]) ?></span><?php endif; ?>

    <label for="urutan">Urutan tampil</label>
    <input type="text" id="urutan" name="urutan" value="<?= e($nilai["urutan"]) ?>">
    <?php if (isset($errors["urutan"])): ?><span class="galat"><?= e($errors["urutan"]) ?></span><?php endif; ?>

    <p><button type="submit"><?= e($tombol) ?></button> <a href="index.php">Batal</a></p>
  </form>
</body>
</html>
