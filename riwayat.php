<?php
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

$query = mysqli_query($conn, "
SELECT booking.*, kereta.nama_kereta, kereta.asal, kereta.tujuan 
FROM booking 
JOIN kereta ON booking.kereta_id = kereta.id
WHERE booking.user='$user'
ORDER BY booking.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Tiket</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 20px;
}

/* Header Section */
.header-area {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto 20px auto;
}

.title {
    margin: 0;
}

.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.card {
    background: white;
    border-radius: 15px;
    padding: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
}

.card h3 {
    margin: 0;
}

.route {
    color: #555;
    margin: 5px 0;
}

.price {
    color: green;
    font-weight: bold;
}

.qr {
    text-align: center;
    margin: 10px 0;
}

/* Tombol Umum */
.btn {
    display: block;
    text-align: center;
    padding: 10px;
    background: #2c5aa0;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    margin-top: 10px;
    font-size: 14px;
    transition: 0.3s;
}

.btn:hover {
    background: #1d3d73;
}

/* Tombol Beranda Khusus */
.btn-home {
    background: #6c757d;
    padding: 8px 15px;
    margin-top: 0; /* Override margin-top agar sejajar judul */
}

.btn-home:hover {
    background: #495057;
}

/* Tombol Bayar Khusus */
.btn-pay {
    background: #28a745;
}

.btn-pay:hover {
    background: #218838;
}

.status {
    margin-top: 10px;
    text-align: center;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="header-area">
    <h2 class="title">📋 Riwayat Tiket</h2>
    <a href="index.php" class="btn btn-home">🏠 Beranda</a>
</div>

<div class="container">

<?php if(mysqli_num_rows($query) > 0) { ?>
    <?php while ($data = mysqli_fetch_assoc($query)) { ?>
    <div class="card">

        <h3><?= $data['nama_kereta'] ?></h3>
        <div class="route"><?= $data['asal'] ?> → <?= $data['tujuan'] ?></div>

        <p>Nama: <?= $data['nama_penumpang'] ?></p>
        <p>Jumlah: <?= $data['jumlah_tiket'] ?></p>
        <p class="price">Rp <?= number_format($data['total_harga']) ?></p>

        <div class="qr">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= $data['kode_tiket'] ?>">
        </div>

        <a class="btn" href="cetak.php?id=<?= $data['id'] ?>" target="_blank">
            ⬇️ Download E-Ticket
        </a>

        <div class="status">
            Status: <span style="color: <?= ($data['status'] == 'Belum Bayar') ? '#856404' : 'green' ?>;">
                <?= $data['status'] ?>
            </span>
        </div>

        <?php if ($data['status'] == 'Belum Bayar') { ?>
            <a class="btn btn-pay" 
               href="bayar.php?id=<?= $data['id'] ?>" 
               onclick="return confirm('Yakin sudah bayar?')">
               ✅ Saya Sudah Bayar
            </a>
        <?php } else { ?>
            <div class="status" style="color:green;">
                ✔️ Transaksi Selesai
            </div>
        <?php } ?>

    </div>
    <?php } ?>
<?php } else { ?>
    <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
        <p>Belum ada riwayat pemesanan.</p>
        <a href="index.php" class="btn" style="display:inline-block;">Cari Tiket Sekarang</a>
    </div>
<?php } ?>

</div>

</body>
</html>