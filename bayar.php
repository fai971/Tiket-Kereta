<?php
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id']);
$user = $_SESSION['user'];

// update status jadi lunas (hanya milik user itu)
mysqli_query($conn, "UPDATE booking 
SET status='Lunas' 
WHERE id='$id' AND user='$user'");

// kembali ke riwayat
header("Location: riwayat.php");
exit;
?>