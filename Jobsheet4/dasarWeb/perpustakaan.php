<?php
$rakBuku = 120;   
$terisi = 85;    
$sisa = $rakBuku - $terisi;

$persenSisa = ($sisa / $rakBuku) * 100;

echo "Diketahui: <br>";
echo "Jumlah rak buku: $rakBuku <br>";
echo "Rak yang terisi: $terisi <br>";
echo "Jawab: <br>";
echo "Sisa Rak Kosong = " . $persenSisa . "%";
?>

