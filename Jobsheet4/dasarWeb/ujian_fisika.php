<?php
   $siswa = [
    ["Andi", 75],
    ["Budi", 88],
    ["Citra", 95],
    ["Dinda", 70],
    ["Farhan", 82],
    ];

    $total = 0;
    $jumlah = 0;

    foreach ($siswa as $data) {
        $total += $data[1];
        $jumlah++;
    }

    $rataRata = $total/$jumlah;

    echo "Rata-rata nilai = " . $rataRata . "<br>";

    echo "Siswa dengan nilai di atas rata-rata <br>";
    foreach ($siswa as $data) {
        $nama = $data[0];
        $nilai = $data[1];  

        if ($nilai > $rataRata) {
            echo $nama ." : ". $nilai ."<br>";
        }
    };