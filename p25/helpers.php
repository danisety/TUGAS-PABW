<?php
declare(strict_types=1);

// e() = escape keluaran (dari P24). Dipakai SETIAP kali menampilkan data.
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

// Panjang teks dalam karakter. Memakai mb_strlen bila ekstensi mbstring ada.
function panjang(string $s): int
{
    return function_exists("mb_strlen") ? mb_strlen($s, "UTF-8") : strlen($s);
}

// Validasi saat data masuk. Mengembalikan array galat: kunci = nama isian.
function validasi_mhs(string $nama, string $nim, string $email): array
{
    $errors = [];

    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi";
    } elseif (panjang($nama) > 50) {
        $errors["nama"] = "Nama maksimal 50 karakter";
    }

    if (!preg_match('/^[0-9]{8}$/', $nim)) {
        $errors["nim"] = "NIM harus 8 digit";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Format email tidak valid";
    } elseif (panjang($email) > 50) {
        $errors["email"] = "Email maksimal 50 karakter";
    }

    return $errors;
}