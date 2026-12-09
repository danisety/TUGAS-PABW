<?php
declare(strict_types=1);

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

function panjang(string $s): int
{
    return function_exists("mb_strlen") ? mb_strlen($s, "UTF-8") : strlen($s);
}

// Pilihan kategori yang sah (daftar tertutup).
const KATEGORI_MATERI = ["huruf", "suku kata", "kata", "angka", "berhitung"];

// Aturan validasi tiap kolom tabel materi.
function validasi_materi(string $judul, string $kategori, string $isi, string $gambar, string $urutan): array
{
    $errors = [];

    if ($judul === "") {
        $errors["judul"] = "Judul wajib diisi";
    } elseif (panjang($judul) > 100) {
        $errors["judul"] = "Judul maksimal 100 karakter";
    }

    if (!in_array($kategori, KATEGORI_MATERI, true)) {
        $errors["kategori"] = "Pilih salah satu kategori yang tersedia";
    }

    if ($isi === "") {
        $errors["isi"] = "Isi materi wajib diisi";
    } elseif (panjang($isi) > 5000) {
        $errors["isi"] = "Isi maksimal 5000 karakter";
    }

    // gambar boleh kosong; bila diisi harus nama berkas sederhana
    if ($gambar !== "" && !preg_match('/^[A-Za-z0-9_.-]{1,255}$/', $gambar)) {
        $errors["gambar"] = "Nama berkas gambar hanya huruf, angka, titik, garis bawah, atau strip";
    }

    if (filter_var($urutan, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 9999]]) === false) {
        $errors["urutan"] = "Urutan harus bilangan bulat 1 sampai 9999";
    }

    return $errors;
}
