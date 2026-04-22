<?php
include 'config.php';

// Set timezone agar waktu sesuai dengan lokasi Indonesia
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM kereta WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data kereta tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Tiket</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* Reset box-sizing */
* { box-sizing: border-box; }

body { 
    font-family: 'Segoe UI', sans-serif; 
    margin: 0; 
    background: url('Gemini_Generated_Image_35wadq35wadq35wa.png') no-repeat center center fixed; 
    background-size: cover; 
    min-height: 100vh; 
    display: flex;
    flex-direction: column;
}

.header { padding: 15px; color: white; display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.2); }
.header a { color: white; text-decoration: none; background: rgba(0,0,0,0.3); padding: 8px 12px; border-radius: 8px; }

.content-wrapper { flex: 1; } /* Menjaga footer tetap di bawah jika konten sedikit */

.container { width: 95%; max-width: 420px; margin: 40px auto; }
.card { background: rgba(255,255,255,0.95); padding: 25px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.4); }
.title { text-align: center; margin-bottom: 20px; color: #2c5aa0; }
.detail { background: #eef3ff; padding: 15px; border-radius: 12px; margin-bottom: 20px; border-left: 5px solid #2c5aa0; }

input, select { width: 100%; padding: 12px; margin: 8px 0; border-radius: 10px; border: 1px solid #ccc; }

.btn { width: 100%; padding: 14px; background: #2c5aa0; color: white; border: none; border-radius: 12px; font-size: 16px; cursor: pointer; transition: 0.3s; display: block; text-align: center; font-weight: bold; text-decoration: none;}
.btn:hover { background: #1d3d73; }

.btn-pay { background: #28a745; margin-top: 15px; }
.btn-pay:hover { background: #218838; }

.result { margin-top: 15px; padding: 15px; background: #d4edda; border-radius: 12px; color: #155724; text-align: center; border: 1px solid #c3e6cb; }
.timer-box { background: #fff3cd; color: #856404; padding: 10px; border-radius: 10px; margin: 12px 0; font-weight: bold; border: 1px solid #ffeeba; }
.qr-img { background: white; padding: 10px; border-radius: 10px; margin-bottom: 10px; }

/* --- STYLE CATATAN KAKI (FOOTER) --- */
.main-footer {
    background: rgba(255, 255, 255, 0.9); /* Sedikit transparan agar background tembus tipis */
    padding: 30px 5%;
    margin-top: 50px;
    color: #333;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
}

.footer-col { flex: 1; min-width: 150px; }
.footer-col h4 { margin-bottom: 12px; font-size: 15px; color: #444; border-bottom: 2px solid #2c5aa0; display: inline-block; }
.footer-col p { font-size: 12px; color: #666; line-height: 1.6; margin: 5px 0; }

.social-icons { display: flex; gap: 10px; margin-top: 10px; }
.social-icons a img { width: 24px; height: 24px; transition: 0.3s; }
.social-icons a:hover { transform: scale(1.2); }

.footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 1px solid #ddd;
    font-size: 12px;
}
.logo-bt { font-weight: bold; color: #2c5aa0; }
.logo-bt span { color: #ffc107; }
</style>
</head>

<body>

<div class="content-wrapper">
    <div class="header">
        <a href="index.php">⬅️ Beranda</a>
        <div>👤 <?= $_SESSION['user']; ?></div>
    </div>

    <div class="container">
        <div class="card">
            <h2 class="title">🎟️ Booking Tiket</h2>

            <div class="detail">
                <p><b><?= $data['nama_kereta'] ?></b></p>
                <p><?= $data['asal'] ?> → <?= $data['tujuan'] ?></p>
                <p>Jam: <?= $data['jam_berangkat'] ?></p>
                <p>Harga: <b>Rp <?= number_format($data['harga']) ?></b></p>
            </div>

            <form method="POST">
                <input type="text" name="nama" placeholder="Nama Penumpang" required>
                <input type="number" name="jumlah" placeholder="Jumlah Tiket" required>

                <select name="metode" required>
                    <option value="">-- Pilih Pembayaran --</option>
                    <option value="DANA">DANA</option>
                    <option value="OVO">OVO</option>
                    <option value="BRImo">BRImo</option>
                    <option value="BCA">BCA</option>
                    <option value="Jago">Bank Jago</option>
                </select>

                <button type="submit" name="pesan" class="btn">
                    🚆 Pesan Sekarang
                </button>
            </form>

            <?php
            if (isset($_POST['pesan'])) {
                $nama = $_POST['nama'];
                $jumlah = $_POST['jumlah'];
                $metode = $_POST['metode'];
                $total = $jumlah * $data['harga'];
                $user = $_SESSION['user'];
                $kode = "TKT-" . time();
                
                $waktu_sekarang = date("Y-m-d H:i:s");
                $waktu_exp = date("Y-m-d H:i:s", strtotime('+1 hours'));

                mysqli_query($conn, "INSERT INTO booking 
                (nama_penumpang, kereta_id, jumlah_tiket, total_harga, user, kode_tiket, metode, status, created_at)
                VALUES ('$nama', '$id', '$jumlah', '$total', '$user', '$kode', '$metode', 'Belum Bayar', '$waktu_sekarang')");
            ?>

            <div class="result">
                <span style="font-size: 1.1em;">✅ <b>Booking Berhasil!</b></span><br>
                Total: <b>Rp <?= number_format($total) ?></b>

                <div class="timer-box">
                    ⚠️ Batas Waktu Pembayaran:<br>
                    <span id="countdown">01:00:00</span>
                </div>

                <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=<?= $kode ?>" class="qr-img"><br>
                
                <div style="margin-bottom: 15px; font-size: 0.9em;">
                    🎫 Kode: <b><?= $kode ?></b><br>
                    💳 Metode: <b><?= $metode ?></b>
                </div>

                <a href="bayar.php?kode=<?= $kode ?>" class="btn btn-pay">
                    💰 BAYAR SEKARANG
                </a>
            </div>

            <script>
                var countDownDate = new Date("<?= $waktu_exp ?>").getTime();
                var x = setInterval(function() {
                    var now = new Date().getTime();
                    var distance = countDownDate - now;
                    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById("countdown").innerHTML = hours + "j " + minutes + "m " + seconds + "s ";

                    if (distance < 0) {
                        clearInterval(x);
                        document.getElementById("countdown").innerHTML = "KADALUWARSA";
                        document.getElementById("countdown").style.color = "red";
                    }
                }, 1000);
            </script>
            <?php } ?>
        </div>
    </div>
</div>

<footer class="main-footer">
    <div class="footer-content">
        <div class="footer-col">
            <h4>Partner</h4>
            <p><strong>wonderful indonesia</strong></p>
            <p>Partner Resmi Kementrian Pariwisata Republik Indonesia</p>
        </div>
        <div class="footer-col">
            <h4>Keamanan</h4>
            <p>VISA | MasterCard | JCB | AMEX</p>
        </div>
        <div class="footer-col">
            <h4>Penghargaan</h4>
            <p>IATA | Top Brand | Superbrands</p>
        </div>
        <div class="footer-col">
            <h4>Ikuti kami</h4>
            <div class="social-icons">
                <a href="#"><img src="fb.png" alt="FB"></a>
                <a href="#"><img src="ig.png" alt="IG"></a>
                <a href="#"><img src="yt.png" alt="YT"></a>
                <a href="#"><img src="tiktok.png" alt="TT"></a>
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