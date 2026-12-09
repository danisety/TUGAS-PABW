<?php
declare(strict_types=1);
require __DIR__ . "/db.php";
require __DIR__ . "/helpers.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/materi_repo.php";

$idMentah = $_GET["id"] ?? $_POST["id"] ?? 0;
$id      = is_string($idMentah) ? (int) $idMentah : 0;
$materi  = materi_cari($pdo, $id);

if ($materi === null) {
    http_response_code(404);
    exit("Data tidak ditemukan.");
}

$nilai = [
    "judul"    => $materi["judul"],
    "kategori" => $materi["kategori"],
    "isi"      => $materi["isi"],
    "gambar"   => (string) $materi["gambar"],
    "urutan"   => (string) $materi["urutan"],
];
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
        materi_ubah($pdo, $id, $nilai["judul"], $nilai["kategori"], $nilai["isi"],
                    $nilai["gambar"] === "" ? null : $nilai["gambar"], (int) $nilai["urutan"]);
        header("Location: index.php?status=diubah");
        exit;
    }
}

$judulHalaman = "Ubah Materi";
$tombol       = "Simpan Perubahan";
require __DIR__ . "/form.php";
