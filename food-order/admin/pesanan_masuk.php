<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'update_status') {
    $order_id = intval($_GET['order_id']);
    $status_baru = mysqli_real_escape_string($conn, $_GET['status']);
    
    mysqli_query($conn, "UPDATE orders SET status = '$status_baru' WHERE id = '$order_id'");
    echo "<script>alert('Status pesanan diperbarui!'); window.location.href='pesanan_masuk.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Masuk - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="welcome-box">
            <h1>Daftar Pesanan Masuk 📥</h1>
            <p>Lakukan interaksi untuk merubah status proses transaksi belanjaan pelanggan.</p>
        </div>

        <div class="content-section">
            <h2>📋 Antrean Histori Belanja User</h2>
            <table>
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Catatan Order</th>
                        <th>Total Bayar</th>
                        <th>Status Transaksi</th>
                        <th>Aksi Interaksi Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($orders)) {
                        $badge_class = ($row['status'] == 'Diproses') ? 'proses' : (($row['status'] == 'Selesai') ? 'selesai' : 'pending');
                    ?>
                        <tr>
                            <td><strong><?= $row['nomor_pesanan']; ?></strong></td>
                            <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                            <td><?= htmlspecialchars($row['catatan'] ?? '-'); ?></td>
                            <td><strong>Rp <?= number_format($row['total_belanja'], 0, ',', '.'); ?></strong></td>
                            <td><span class="badge <?= $badge_class; ?>"><?= $row['status']; ?></span></td>
                            <td>
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <a href="?action=update_status&order_id=<?= $row['id']; ?>&status=Diproses" class="btn-action btn-proses">Proses</a>
                                <?php endif; ?>
                                
                                <?php if ($row['status'] == 'Diproses' || $row['status'] == 'Pending'): ?>
                                    <a href="?action=update_status&order_id=<?= $row['id']; ?>&status=Selesai" class="btn-action btn-selesai">Selesaikan</a>
                                <?php endif; ?>
                                
                                <?php if ($row['status'] == 'Selesai'): ?>
                                    <span style="color: #2ecc71; font-weight: 500;">Selesai Diinteraksi ✅</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>