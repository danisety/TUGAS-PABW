<?php

declare(strict_types=1);
require __DIR__ . "/../api_helpers.php";
require __DIR__ . "/../db.php";
require __DIR__ . "/../materi_repo.php";
require __DIR__ . "/../helpers.php";

function isian_materi(): array
{
    $data = baca_json();
    $isi = [];
    foreach (["judul", "kategori", "isi", "gambar"] as $k) {
        $isi[$k] = is_string($data[$k] ?? null) ? trim($data[$k]) : "";
    }

    $u = $data["urutan"] ?? "1";
    $isi["urutan"] = is_int($u) ? (string) $u : (is_string($u) ? trim($u) : "");

    $errors = validasi_materi($isi["judul"], $isi["kategori"], $isi["isi"], $isi["gambar"], $isi["urutan"]);
    if ($errors !== []) {
        kirim_json(["error" => "Validasi gagal", "rinci" => $errors], 422);
    }
    return $isi;
}

$metode = $_SERVER["REQUEST_METHOD"];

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

if (($metode === "PUT" || $metode === "DELETE") && $id === null) {
    kirim_json(["error" => "Parameter id wajib diisi"], 400);
}

$materi = null;
if ($id !== null) {
    $materi = materi_cari($pdo, $id);
    if ($materi === null) {
        kirim_json(["error" => "Data tidak ditemukan"], 404);
    }
}

switch ($metode) {
    case "GET":
        kirim_json(["data" => $materi ?? materi_semua($pdo)]);

    case "POST":
        $isi  = isian_materi();
        $baru = materi_tambah(
            $pdo,
            $isi["judul"],
            $isi["kategori"],
            $isi["isi"],
            $isi["gambar"] === "" ? null : $isi["gambar"],
            (int) $isi["urutan"]
        );
        header("Location: materi.php?id=$baru");
        kirim_json(["data" => materi_cari($pdo, $baru)], 201);

    case "PUT":
        $isi = isian_materi();
        materi_ubah(
            $pdo,
            $id,
            $isi["judul"],
            $isi["kategori"],
            $isi["isi"],
            $isi["gambar"] === "" ? null : $isi["gambar"],
            (int) $isi["urutan"]
        );
        kirim_json(["data" => materi_cari($pdo, $id)]);

    case "DELETE":
        try {
            materi_hapus($pdo, $id);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1451) {
                throw $e;
            }
            kirim_json(["error" => "Materi masih dipakai data lain (soal atau percobaan kuis)"], 409);
        }
        kirim_json(["pesan" => "Data dihapus"]);

    default:
        header("Allow: GET, POST, PUT, DELETE");
        kirim_json(["error" => "Metode tidak didukung"], 405);
}
