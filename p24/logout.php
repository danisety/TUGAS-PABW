<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';

// Logout hanya lewat POST bertoken, bukan link biasa.
$token = isset($_POST["csrf"]) && is_string($_POST["csrf"]) ? $_POST["csrf"] : null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_valid($token)) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

http_response_code(403);
exit("Logout ditolak: harus POST dengan token CSRF yang valid.");