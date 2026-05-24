<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
}

// Ambil total akumulasi pendapatan bersih
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_belanja) as total FROM orders WHERE status = 'Selesai'"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rekap Pendapatan - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="welcome-box" style="border-bottom: 5px solid #2ecc71;">
            <h1>Laporan Keuangan & Omzet Masuk 💰</h1>
            <p>Berikut adalah rincian dana masuk dari seluruh transaksi kuliner yang telah selesai diproses.</p>
        </div>

        <div class="stats-container" style="margin-bottom: 30px;">
            <div class="stat-card" style="border-left-color: #2ecc71; width: 100%; flex: none;">
                <h3>Total Dana Bersih Berhasil Dicairkan</h3>
                <p style="font-size: 32px; color: #2ecc71;">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></p>
            </div>
        </div>

        <div class="content-section">
            <h2>📜 Histori Transaksi Selesai (Uang Masuk)</h2>
            <table>
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tanggal Selesai</th>
                        <th>Catatan Pembelian</th>
                        <th>Jumlah Pembayaran</th>
                        <th>Status Audit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $laporan = mysqli_query($conn, "SELECT * FROM orders WHERE status='Selesai' ORDER BY id DESC");
                    if (mysqli_num_rows($laporan) > 0) {
                        while ($row = mysqli_fetch_assoc($laporan)) {
                    ?>
                            <tr>
                                <td><span style="color: #6a0dad; font-weight: 600;"><?= $row['nomor_pesanan']; ?></span></td>
                                <td><?= date('d M Y - H:i', strtotime($row['tanggal'])); ?> WIB</td>
                                <td><?= $row['catatan'] ? htmlspecialchars($row['catatan']) : '<span style="color:#aaa; font-style:italic;">Tidak ada catatan</span>'; ?></td>
                                <td><strong style="color: #2ecc71;">+ Rp <?= number_format($row['total_belanja'], 0, ',', '.'); ?></strong></td>
                                <td><span class="badge selesai">Lunas & Selesai</span></td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 30px; color: #7f8c8d;'>Belum ada dana masuk dari transaksi user.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            
            <div style="margin-top: 20px;">
                <a href="dashboard.php" class="btn-action btn-proses" style="background: #7f8c8d; padding: 10px 20px;">← Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

</body>
</html>