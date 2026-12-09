<?php
declare(strict_types=1);
require __DIR__ . "/db.php";
require __DIR__ . "/helpers.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/materi_repo.php";

$daftar = materi_semua($pdo);

$pesanStatus = [
    "tersimpan"       => "Materi berhasil disimpan.",
    "diubah"          => "Materi berhasil diubah.",
    "dihapus"         => "Materi berhasil dihapus.",
    "tidak-ditemukan" => "Materi tidak ditemukan.",
    "masih-dipakai"   => "Materi tidak bisa dihapus karena masih dipakai data lain (soal atau percobaan kuis).",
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
    body  { font-family: Arial, sans-serif; max-width: 820px; margin: 2rem auto; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #999; padding: .4rem .6rem; text-align: left; }
    th    { background: #eee; }
    .info { background: #fff8e1; border: 1px solid #f9a825; padding: .5rem; }
    form.inline { display: inline; }
  </style>
</head>
<body>
  <h1><?= e($env["APP_NAME"]) ?></h1>
  <?php if ($pesan !== ""): ?><p class="info"><?= e($pesan) ?></p><?php endif; ?>
  <p><a href="tambah.php">+ Tambah materi</a></p>

  <table>
    <tr><th>ID</th><th>Urutan</th><th>Judul</th><th>Kategori</th><th>Aksi</th></tr>
    <?php foreach ($daftar as $m): ?>
      <tr>
        <td><?= (int) $m["id_materi"] ?></td>
        <td><?= (int) $m["urutan"] ?></td>
        <td><?= e($m["judul"]) ?></td>
        <td><?= e($m["kategori"]) ?></td>
        <td>
          <a href="edit.php?id=<?= (int) $m["id_materi"] ?>">Edit</a>
          <form class="inline" method="post" action="hapus.php" onsubmit="return confirm('Hapus materi ini?');">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int) $m["id_materi"] ?>">
            <button type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if ($daftar === []): ?><tr><td colspan="5">Belum ada materi.</td></tr><?php endif; ?>
  </table>
</body>
</html>
