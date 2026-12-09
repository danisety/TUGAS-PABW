<?php
declare(strict_types=1);
require __DIR__ . "/db.php";
require __DIR__ . "/helpers.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/mahasiswa_repo.php";

$daftar = mhs_semua($pdo);

// Pesan status: ditentukan dari daftar tetap, bukan dicetak dari URL.
$pesanStatus = [
    "tersimpan"       => "Data berhasil disimpan.",
    "diubah"          => "Data berhasil diubah.",
    "dihapus"         => "Data berhasil dihapus.",
    "tidak-ditemukan" => "Data tidak ditemukan.",
];
$status = (string) ($_GET["status"] ?? "");
$pesan  = $pesanStatus[$status] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= e($env["APP_NAME"]) ?></title>
  <style>
    body  { font-family: Arial, sans-serif; max-width: 760px; margin: 2rem auto; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #999; padding: .4rem .6rem; text-align: left; }
    th    { background: #eee; }
    .info { background: #e6f4ea; border: 1px solid #2e7d32; padding: .5rem; }
    form.inline { display: inline; }
  </style>
</head>
<body>
  <h1><?= e($env["APP_NAME"]) ?></h1>

  <?php if ($pesan !== ""): ?>
    <p class="info"><?= e($pesan) ?></p>
  <?php endif; ?>

  <p><a href="tambah.php">+ Tambah mahasiswa</a></p>

  <table>
    <tr><th>ID</th><th>Nama</th><th>NIM</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($daftar as $m): ?>
      <tr>
        <td><?= (int) $m["id"] ?></td>
        <td><?= e($m["nama"]) ?></td>
        <td><?= e($m["nim"]) ?></td>
        <td><?= e((string) $m["email"]) ?></td>
        <td>
          <a href="edit.php?id=<?= (int) $m["id"] ?>">Edit</a>
          <form class="inline" method="post" action="hapus.php"
                onsubmit="return confirm('Hapus data ini?');">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int) $m["id"] ?>">
            <button type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if ($daftar === []): ?>
      <tr><td colspan="5">Belum ada data.</td></tr>
    <?php endif; ?>
  </table>
</body>
</html>