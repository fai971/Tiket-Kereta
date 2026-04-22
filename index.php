<?php
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Kereta</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        /* HEADER USER */
        .topbar {
            padding: 10px 20px;
            text-align: right;
            background: #2c5aa0;
            color: white;
        }

        .topbar a {
            color: #ffd;
            text-decoration: none;
            margin-left: 10px;
        }

        /* HERO */
        .hero {
            background: url('https://images.unsplash.com/photo-1474487548417-781cb71495f3') no-repeat center;
            background-size: cover;
            height: 300px;
            color: white;
            display: flex;
            align-items: center;
            padding: 40px;
        }

        .hero h1 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        /* CONTAINER */
        .container {
            width: 90%;
            margin: -50px auto 20px;
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2c5aa0;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .btn {
            background: #2c5aa0;
            color: white;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn:hover {
            background: #1d3d73;
        }

        .price {
            color: green;
            font-weight: bold;
        }

        /* TAMBAHAN CSS FOOTER */
        .main-footer {
            background: white;
            padding: 40px 5%;
            margin-top: 50px;
            border-top: 1px dashed #ccc;
            color: #333;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .footer-col h4 {
            margin-bottom: 15px;
            font-size: 16px;
            color: #444;
        }

        .footer-col p {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
            max-width: 250px;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px dashed #ccc;
            font-size: 14px;
        }

        /* PERBAIKAN CSS UNTUK IKON SOSIAL MEDIA AGAR RAPI */
        .social-icons {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .social-icons a {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 32px; /* Kotak kontainer tetap */
            height: 32px;
            text-decoration: none;
            transition: transform 0.2s;
        }

        .social-icons a img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* Menjaga proporsi ikon agar tidak gepeng */
        }

        .social-icons a:hover {
            transform: scale(1.15); /* Efek zoom saat kursor di atas ikon */
        }
        
        .logo-bt {
            font-weight: bold;
            color: #007bff;
        }
        .logo-bt span { color: #ffc107; }
    </style>
</head>
<body>

<div class="topbar">
    Halo, <?= $_SESSION['user']; ?> |
    <a href="logout.php">Logout</a>
</div>

<div class="hero">
    <div>
        <h1>Daftar Kereta</h1>
        <p>Pilih kereta dan pesan tiket dengan mudah</p>
    </div>
</div>

<div class="container">
    <h2>Kereta Tersedia</h2>

    <table>
        <tr>
            <th>Nama</th>
            <th>Asal</th>
            <th>Tujuan</th>
            <th>Jam</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query = mysqli_query($conn, "SELECT * FROM kereta");
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $data['nama_kereta'] ?></td>
            <td><?= $data['asal'] ?></td>
            <td><?= $data['tujuan'] ?></td>
            <td><?= $data['jam_berangkat'] ?></td>
            <td class="price">Rp <?= number_format($data['harga']) ?></td>
            <td>
                <a class="btn" href="booking.php?id=<?= $data['id'] ?>">Pesan</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<footer class="main-footer">
    <div class="footer-content">
        <div class="footer-col">
            <h4>Partner</h4>
            <p><strong>wonderful indonesia</strong><br>
            Partner Resmi Kementrian Pariwisata Republik Indonesia</p>
        </div>
        <div class="footer-col">
            <h4>Keamanan transaksi</h4>
            <p>VISA | MasterCard | JCB | AMEX</p>
        </div>
        <div class="footer-col">
            <h4>Penghargaan</h4>
            <p>IATA | Top Brand | Superbrands</p>
        </div>
        <div class="footer-col">
            <h4>Ikuti kami</h4>
            <div class="social-icons">
                <a href="#"><img src="fb.png" alt="Facebook"></a>
                <a href="#"><img src="ig.png" alt="Instagram"></a>
                <a href="#"><img src="yt.png" alt="YouTube"></a>
                <a href="#"><img src="tiktok.png" alt="TikTok"></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div>© 2011-2026 PT. Global Tiket Network. All Rights Reserved.</div>
        <div class="logo-bt">Lampung<span>tiket</span></div>
    </div>
</footer>

</body>
</html>