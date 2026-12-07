<?php
declare(strict_types=1);
require __DIR__ . '/helpers.php';

$q  = $_GET["q"]  ?? "";
$pw = $_GET["pw"] ?? "";
if (!is_string($q) || !is_string($pw)) { $q = $pw = ""; }

$hash = password_hash($pw, PASSWORD_DEFAULT);

echo "<p>Hasil pencarian: " . e($q) . "</p>";
echo "<p>Hash kata sandi: " . e($hash) . "</p>";
echo "<p>Panjang hash: " . strlen($hash) . " karakter</p>";
echo "<p>password_verify: " . (password_verify($pw, $hash) ? "cocok (true)" : "tidak cocok (false)") . "</p>";