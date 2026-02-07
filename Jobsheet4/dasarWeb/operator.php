<?php
$a = 10;
$b = 5;

$hasilTambah = $a + $b;
$hasilKurang = $a - $b;
$hasilKali = $a * $b;
$hasilBagi = $a / $b;
$sisaBagi = $a % $b;
$pangkat = $a ** $b;

echo "Hasil tambah: $hasilTambah <br>";
echo "Hasil kurang: $hasilKurang <br>";
echo "Hasil kali: $hasilKali <br>";
echo "Hasil bagi: $hasilBagi <br>";
echo "Hasil bagi: $sisaBagi <br>";
echo "Hasil pangkat: $pangkat <br>";
echo "<br>";

$hasilSama = $a == $b;
$hasilTidakSama = $a != $b;
$hasilLebihKecil = $a < $b;
$hasilLebihBesar = $a > $b;
$hasilLebihKecilSama = $a <= $b;
$hasilLebihBesarSama = $a >= $b;    

echo "Hasil sama: $hasilSama <br>";
echo "Hasil tidak sama: $hasilTidakSama <br>";
echo "Hasil lebih kecil: $hasilLebihKecil <br>";
echo "Hasil lebih besar: $hasilLebihBesar <br>";
echo "Hasil lebih kecil sama: $hasilLebihKecilSama <br>";
echo "Hasil lebih besar sama: $hasilLebihBesarSama <br>";
echo "<br>";

$hasilAnd = $a && $b;
$hasilOr = $a || $b;
$hasilNotA = !$a;
$hasilNotB = !$b;  

echo "Hasil and: $hasilAnd <br>";
echo "Hasil Or: $hasilOr <br>";
echo "Hasil NotA: $hasilNotA <br>";
echo "Hasil NotB: A$hasilNotB <br>";
echo "<br>";

$tambah = $a += $b;
$kurang = $a -= $b;
$kali = $a *= $b;
$bagi = $a /= $b;
$Modulus = $a %= $b;

echo "Hasil tambah 1: $tambah <br>";
echo "Hasil kurang 1: $kurang <br>";
echo "Hasil kalli 1: $kali <br>";
echo "Hasil bagi 1: $bagi <br>";
echo "Hasil modulus 1: $Modulus <br>";
echo "<br>";

$hasilIdentik = $a === $b;
$hasilTidakIdentik = $a !== $b;

echo "Hasil identik: $hasilIdentik <br>";
echo "Hasil tidak identik: $hasilTidakIdentik <br>";
echo "<br>";

$kursi = 45;
$dipakai = 28;
$sisa = $kursi - $dipakai;
$persenSisa = ($sisa/$kursi) * 100;

echo "Diketahui: <br>";
echo "Jumlah kursi: $kursi <br>";
echo "Kursi yang dipakai: $dipakai <br>";
echo "Jawab: <br>";
echo 'Sisa Kursi Kosong = '. $persenSisa . "%";
