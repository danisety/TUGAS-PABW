<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

// session_start() harus berjalan SEBELUM ada keluaran HTML apa pun
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Token CSRF: acak, dibuat sekali per sesi
function csrf_token(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

// Token dari form dibandingkan dengan token di sesi
function csrf_valid(?string $token): bool
{
    return isset($_SESSION["csrf"]) && is_string($token)
        && hash_equals($_SESSION["csrf"], $token);
}

// Dipanggil di baris awal setiap halaman terproteksi
function require_login(): void
{
    if (empty($_SESSION["user"])) {
        header("Location: login.php");
        exit;
    }
}