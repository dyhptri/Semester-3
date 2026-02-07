<?php
function perkenalan($nama, $salam="Assalamualaikum"){
    echo $salam.", ";
    echo "Perkenalkan, nama saya ".$nama."</br>";
    echo "Senang berkenalan dengan Anda</br>";
}

perkenalan("Diyah Ramadhani","Hallo");

echo "<hr>";

$saya = "Fiza";
$ucapanSalam = "Selamat Pagi";

perkenalan($saya);

// function perkenalan() {
//         echo "Assalamualaikum, ";
//         echo "Perkenalkan, nama saya Diyah</br>";
//         echo "Senang berkenalan dengan Anda</br>";
//     }
    
//     perkenalan();
//     perkenalan();
?>