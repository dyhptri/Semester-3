<?php
    //Konfigurasi koneksi postgreSql
    $host = 'localhost';
    $port = '5432';
    $dbname = 'prakwebdb';
    $username = 'postgres';
    $password = '12345678';

    //Membuat koneksi
    $conn = pg_connect("host=$host port=$port dbname=$dbname user=$username password=$password");
    if(!$conn) {
        die('Koneksi gagal: ' . pg_last_error());
    } 


    //Set encoding (opsional tapi dianjurkan)
    pg_set_client_encoding($conn, 'UTF8');
?>