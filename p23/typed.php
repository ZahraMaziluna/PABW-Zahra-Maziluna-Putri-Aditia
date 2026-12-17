<?php
declare(strict_types=1);

function luasPersegiPanjang(float $p, float $l): float {
    return $p * $l;
}

echo "Luas (5 x 3): " . luasPersegiPanjang(5, 3) . "<br>";
echo luasPersegiPanjang("2 meter", 3);
