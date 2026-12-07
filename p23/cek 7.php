<?php
$s = "ditolak"; echo match ($s) { "diterima" => "A", "ditolak" => "B", default => "C" };
?>