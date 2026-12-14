<?php
declare(strict_types=1);
require __DIR__ . "/../api_helpers.php";      
require __DIR__ . "/../db.php";
require __DIR__ . "/../mahasiswa_repo.php";
require __DIR__ . "/../helpers.php";

// Mengambil dan memvalidasi isian mahasiswa dari badan JSON
function isian_mhs(): array
{
    $data = baca_json();
    $isi = [];
    foreach (["nama", "nim", "email"] as $k) {
        $isi[$k] = is_string($data[$k] ?? null) ? trim($data[$k]) : "";
    }

    $errors = validasi_mhs($isi["nama"], $isi["nim"], $isi["email"]);
    if ($errors !== []) {
        kirim_json(["error" => "Validasi gagal", "rinci" => $errors], 422);
    }
    return $isi;
}

$metode = $_SERVER["REQUEST_METHOD"];

// Autentikasi siapa dan apa yang boleh dilakukan
$peran = peran_dari_token($env);
if ($metode !== "GET" && $peran !== "admin") {
    kirim_json(["error" => "Peran Anda hanya boleh membaca"], 403);
}

$id = null;
if (isset($_GET["id"])) {
    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);
    if ($id === false) {
        kirim_json(["error" => "id harus bilangan bulat"], 400);
    }
}

// PUT dan DELETE selalu menunjuk satu data
if (($metode === "PUT" || $metode === "DELETE") && $id === null) {
    kirim_json(["error" => "Parameter id wajib diisi"], 400);
}

$mhs = null;
if ($id !== null) {
    $mhs = mhs_cari($pdo, $id);
    if ($mhs === null) {
        kirim_json(["error" => "Data tidak ditemukan"], 404);
    }
}

switch ($metode) {
    case "GET":
        kirim_json(["data" => $mhs ?? mhs_semua($pdo)]);

    case "POST":
        $isi  = isian_mhs();
        $baru = mhs_tambah($pdo, $isi["nama"], $isi["nim"], $isi["email"]);
        header("Location: mahasiswa.php?id=$baru");
        kirim_json(["data" => mhs_cari($pdo, $baru)], 201);

    case "PUT":
        $isi = isian_mhs();
        mhs_ubah($pdo, $id, $isi["nama"], $isi["nim"], $isi["email"]);
        kirim_json(["data" => mhs_cari($pdo, $id)]);

    case "DELETE":
        mhs_hapus($pdo, $id);
        kirim_json(["pesan" => "Data dihapus"]);

    default:
        header("Allow: GET, POST, PUT, DELETE");
        kirim_json(["error" => "Metode tidak didukung"], 405);
}