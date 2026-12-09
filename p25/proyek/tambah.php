<?php
declare(strict_types=1);
require __DIR__ . "/db.php";
require __DIR__ . "/helpers.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/materi_repo.php";

$nilai  = ["judul" => "", "kategori" => "", "isi" => "", "gambar" => "", "urutan" => "1"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = isset($_POST["csrf"]) && is_string($_POST["csrf"]) ? $_POST["csrf"] : null;
    if (!csrf_valid($token)) {
        http_response_code(403);
        exit("Token CSRF tidak valid.");
    }

    foreach ($nilai as $k => $_) {
        $v = $_POST[$k] ?? "";
        $nilai[$k] = is_string($v) ? trim($v) : "";
    }

    $errors = validasi_materi($nilai["judul"], $nilai["kategori"], $nilai["isi"], $nilai["gambar"], $nilai["urutan"]);

    if ($errors === []) {
        materi_tambah($pdo, $nilai["judul"], $nilai["kategori"], $nilai["isi"],
                      $nilai["gambar"] === "" ? null : $nilai["gambar"], (int) $nilai["urutan"]);
        header("Location: index.php?status=tersimpan");
        exit;
    }
}

$judulHalaman = "Tambah Materi";
$tombol       = "Simpan";
require __DIR__ . "/form.php";
