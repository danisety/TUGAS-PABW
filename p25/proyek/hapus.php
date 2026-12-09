<?php
declare(strict_types=1);
require __DIR__ . "/db.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/materi_repo.php";

$token = isset($_POST["csrf"]) && is_string($_POST["csrf"]) ? $_POST["csrf"] : null;

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid($token)) {
    http_response_code(403);
    exit("Permintaan tidak valid.");
}

$idMentah = $_POST["id"] ?? 0;
$id = is_string($idMentah) ? (int) $idMentah : 0;

try {
    $jumlah = materi_hapus($pdo, $id);
    $status = $jumlah > 0 ? "dihapus" : "tidak-ditemukan";
} catch (PDOException $e) {
    // Kode 1451: masih ada soal/percobaan kuis yang menunjuk materi ini (FK RESTRICT).
    if ((int) ($e->errorInfo[1] ?? 0) !== 1451) {
        throw $e;
    }
    $status = "masih-dipakai";
}

header("Location: index.php?status=" . $status);
exit;
