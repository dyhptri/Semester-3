<?php
date_default_timezone_set("Asia/Jakarta");

$koneksi = pg_connect("host=localhost port=5432 dbname=prakwebdb. user=postgres password=12345678");

if (!$koneksi) {
    die("Koneksi gagal: " . pg_last_error());
}
?>