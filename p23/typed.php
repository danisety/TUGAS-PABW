<?php
declare(strict_types=1);

function luasPersegiPanjang(float $p, float $l): float
{
    return $p * $l;
}

echo "Luas 3.5 x 2 = " . luasPersegiPanjang(3.5, 2) . "<br>";
//(teks error) echo luasPersegiPanjang(3.5, "2 meter");