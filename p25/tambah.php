<?php
declare(strict_types=1);
require __DIR__ . "/db.php";
require __DIR__ . "/helpers.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/mahasiswa_repo.php";

$nilai  = ["nama" => "", "nim" => "", "email" => ""];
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
        mhs_tambah($pdo, $nilai["nama"], $nilai["nim"], $nilai["email"]);
        header("Location: index.php?status=tersimpan");   // Post-Redirect-Get
        exit;
    }
}

$judul  = "Tambah Mahasiswa";
$tombol = "Simpan";
require __DIR__ . "/form.php";