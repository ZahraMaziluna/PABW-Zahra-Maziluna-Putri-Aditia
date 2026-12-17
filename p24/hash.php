<?php
declare(strict_types=1);
$hash = password_hash('rahasia123', PASSWORD_DEFAULT);
echo 'Hash: ' . $hash . '<br>';
echo 'Panjang: ' . strlen($hash) . ' karakter<br>';
echo '4 karakter awal: ' . substr($hash, 0, 4);
