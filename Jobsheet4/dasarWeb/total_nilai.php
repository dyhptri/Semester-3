<?php
$nilai = [80, 95, 67, 72, 88, 91, 76, 84, 69, 93, 78, 85];

sort($nilai);

$total = 0;
$jumlah = 0;

for ($i=2; $i < count($nilai) - 2 ; $i++) { 
    $total += $nilai[$i];
    $jumlah++;
}

$rataRataNilai = $total / $jumlah;

echo "Total nilai setelah mengabaikan tertinggi dan terendah: $total <br>";
echo "Rata-rata nilai =  $rataRataNilai <br>";