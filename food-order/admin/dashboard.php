<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$total_menu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM foods"))['total'];
$pesanan_baru = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status != 'Selesai'"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_belanja) as total FROM orders WHERE status = 'Selesai'"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="welcome-box">
            <h1>Selamat Datang, Admin <?= htmlspecialchars($_SESSION['user']); ?>! 👋</h1>
            <p>Kelola pesanan masuk dan lakukan interaksi pembaruan histori transaksi user di bawah ini.</p>
        </div>

        <div class="stats-container">
            
            <a href="kelola_menu.php" class="stat-card-link">
                <div class="stat-card" style="border-left-color: #6a0dad;">
                    <h3>Total Menu</h3>
                    <p><?= $total_menu; ?> Makanan</p>
                    <span class="click-hint">Lihat Detail Katalog →</span>
                </div>
            </a>

            <a href="pesanan_masuk.php" class="stat-card-link">
                <div class="stat-card" style="border-left-color: #e67e22;">
                    <h3>Pesanan Aktif</h3>
                    <p><?= $pesanan_baru; ?> Transaksi</p>
                    <span class="click-hint">Lihat Antrean Masuk →</span>
                </div>
            </a>

            <a href="total_pendapatan.php" class="stat-card-link">
                <div class="stat-card" style="border-left-color: #2ecc71;">
                    <h3>Total Pendapatan</h3>
                    <p>Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></p>
                    <span class="click-hint">Lihat Rekap Omzet →</span>
                </div>
            </a>

        </div>

        <div class="content-section">
            <h2>📋 Ringkasan Aktivitas Sistem</h2>
            <p>Selamat datang di pusat kendali FoodOrder. Melalui dashboard ini, Anda dapat memantau dan mengelola seluruh aktivitas operasional secara real-time. Gunakan menu bar di sebelah kiri untuk memperbarui katalog kuliner, mengontrol hak akses data pengguna, serta melacak setiap transaksi masuk dengan cepat dan efisien.</p>
        </div>
    </div>

</body>
</html>