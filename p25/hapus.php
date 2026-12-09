<?php
declare(strict_types=1);
require __DIR__ . "/db.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/mahasiswa_repo.php";

$token = isset($_POST["csrf"]) && is_string($_POST["csrf"]) ? $_POST["csrf"] : null;

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid($token)) {
    http_response_code(403);
    exit("Permintaan tidak valid.");
}

$idMentah = $_POST["id"] ?? 0;
$jumlah = mhs_hapus($pdo, is_string($idMentah) ? (int) $idMentah : 0);

header("Location: index.php?status=" . ($jumlah > 0 ? "dihapus" : "tidak-ditemukan"));
exit;