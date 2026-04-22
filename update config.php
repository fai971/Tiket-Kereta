<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "tiket_kereta");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>