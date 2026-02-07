<?php
    $harga = 250000;
    $diskon = 0.15; 

    if ($harga > 200000) {
        $potongan = $diskon * $harga;
        $hargaSetelahDiskon = $harga - $potongan;
    } else {
        $hargaSetelahDiskon = $harga;
    }

    echo "Harga setelah diskon adalah: Rp $hargaSetelahDiskon";
