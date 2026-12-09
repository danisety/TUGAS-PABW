<?php
declare(strict_types=1);
require __DIR__ . "/db.php";
require __DIR__ . "/helpers.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/mahasiswa_repo.php";

$idMentah = $_GET["id"] ?? $_POST["id"] ?? 0;
$id  = is_string($idMentah) ? (int) $idMentah : 0;
$mhs = mhs_cari($pdo, $id);

if ($mhs === null) {
    http_response_code(404);
    exit("Data tidak ditemukan.");
}

$nilai  = ["nama" => $mhs["nama"], "nim" => $mhs["nim"], "email" => (string) $mhs["email"]];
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

    $errors = validasi_mhs($nilai["nama"], $nilai["nim"], $nilai["email"]);

    if ($errors === []) {
        mhs_ubah($pdo, $id, $nilai["nama"], $nilai["nim"], $nilai["email"]);
        header("Location: index.php?status=diubah");
        exit;
    }
}

$judul  = "Ubah Mahasiswa";
$tombol = "Simpan Perubahan";
require __DIR__ . "/form.php";