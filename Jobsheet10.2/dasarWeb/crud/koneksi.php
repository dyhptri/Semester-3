<?php
// koneksi ke database
$koneksi = pg_connect("host=localhost dbname=prakwebdb user=postgres password=12345678");

// Periksa koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . pg_last_error());
}
?>