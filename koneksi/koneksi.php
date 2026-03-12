<?php
$koneksi = new mysqli("localhost", "root", "", "absen", 8111);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>