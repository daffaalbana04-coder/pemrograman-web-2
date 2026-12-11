<?php
$value  = 'rahadian';
$value2 = 'rahadi ramelan';

// cookie tanpa waktu kedaluwarsa (hilang saat browser ditutup)
setcookie("username", $value);

// cookie dengan masa berlaku 1 jam
setcookie("namalengkap", $value2, time() + 3600); /* expire in 1 hour */

echo "<h1>Ini halaman pengesetan cookie</h1>";
echo "<h2>Klik <a href='cookie2.php'>di sini</a> untuk pemeriksaan cookies</h2>";
?>