<?php if (isset($_SESSION['user'])) { ?>
<div class="navbar">
    <div class="left">
        <a href="index.php">🏠 Home</a>
        <a href="riwayat.php">📋 Riwayat</a>
    </div>

    <div class="right">
        <span>👤 <?= $_SESSION['user']; ?></span>
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>
<?php } ?>