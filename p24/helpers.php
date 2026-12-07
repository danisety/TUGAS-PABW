<?php
declare(strict_types=1);

// e() = escape keluaran, dipakai SETIAP kali menampilkan data dari pengguna
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}