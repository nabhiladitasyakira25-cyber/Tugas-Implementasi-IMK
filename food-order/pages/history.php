<?php
session_start();
include '../config/koneksi.php';

// --- LOGIKA TOMBOL "BELI LAGI" ---
if (isset($_GET['action']) && $_GET['action'] == 'reorder' && isset($_GET['order_id'])) {
    $reorder_id = intval($_GET['order_id']);
    
    // Tarik semua daftar item yang terdaftar pada pesanan lama tersebut
    $items_query = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = '$reorder_id'");
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    while ($item = mysqli_fetch_assoc($items_query)) {
        $food_id = $item['food_id'];
        $qty = $item['qty'];
        
        // Masukkan kembali kuantitas barang ke dalam session cart
        if (isset($_SESSION['cart'][$food_id])) {
            $_SESSION['cart'][$food_id] += $qty;
        } else {
            $_SESSION['cart'][$food_id] = $qty;
        }
    }
    
    echo "<script>alert('Semua menu pesanan berhasil dimasukkan kembali ke keranjang!'); window.location.href='cart.php';</script>";
    exit;
}

// Fungsi konversi format tanggal bawaan SQL menjadi format tanggal bahasa Indonesia
function formatTanggalIndo($dateStr) {
    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $timestamp = strtotime($dateStr);
    $tgl = date('j', $timestamp);
    $bln = $months[intval(date('n', $timestamp))];
    $thn = date('Y', $timestamp);
    return "$tgl $bln $thn";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pesanan - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f5f5f5; }
        .history-container { width: 90%; max-width: 900px; margin: 40px auto; }
        .history-header { margin-bottom: 35px; }
        .history-header h1 { font-size: 32px; color: #6a0dad; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .history-header p { color: #666; margin-top: 5px; font-size: 16px; }
        
        .history-card { background: white; border-radius: 20px; padding: 25px; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: 1px solid #eaeaea; }
        .card-top { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .date-info { font-size: 14px; color: #777; }
        .invoice-num { font-size: 16px; font-weight: bold; color: #333; margin-top: 3px; }
        .status-badge { background: #e8f8f0; color: #2ecc71; padding: 6px 15px; border-radius: 10px; font-size: 14px; font-weight: 600; }
        
        
        .card-main { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .item-details { display: flex; gap: 20px; align-items: center; }
        .item-details img { width: 90px; height: 90px; object-fit: cover; border-radius: 15px; }
        .item-info h3 { font-size: 18px; color: #333; margin-bottom: 5px; }
        .item-info p { color: #777; font-size: 14px; }
        
        .price-info { text-align: right; }
        .price-info p { font-size: 13px; color: #888; }
        .price-info .total-price { font-size: 20px; font-weight: bold; color: #6a0dad; margin-top: 5px; }
        
  
        .card-actions { display: flex; justify-content: flex-end; gap: 12px; }
        .btn-detail { background: white; color: #6a0dad; border: 1px solid #6a0dad; padding: 10px 22px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer; transition: 0.2s; }
        .btn-detail:hover { background: #f3e8ff; }
        .btn-reorder { background: #6a0dad; color: white; padding: 10px 22px; border-radius: 12px; text-decoration: none; font-size: 14px; font-weight: 600; transition: 0.2s; display: inline-block; }
        .btn-reorder:hover { background: #5700b3; }
        
        .empty-history { background: white; padding: 50px; border-radius: 20px; text-align: center; border: 1px solid #eaeaea; color: #555; }
    </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="history-container">
    <div class="history-header">
        <h1>📜 Riwayat Pesanan</h1>
        <p>Pantau status pengiriman dan cek riwayat transaksi makanan kuliner kamu.</p>
    </div>

    <?php

    $orders_query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

    if (mysqli_num_rows($orders_query) > 0) {
        while ($order = mysqli_fetch_assoc($orders_query)) {
            $order_id = $order['id'];
            
            $item_query = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = '$order_id' LIMIT 1");
            $first_item = mysqli_fetch_assoc($item_query);
            
            $count_query = mysqli_query($conn, "SELECT SUM(qty) as total_qty FROM order_items WHERE order_id = '$order_id'");
            $count_data = mysqli_fetch_assoc($count_query);
            $total_barang = $count_data['total_qty'];
    ?>
            <div class="history-card">
                <div class="card-top">
                    <div>
                        <div class="date-info">Belanja pada <?= formatTanggalIndo($order['tanggal']); ?></div>
                        <div class="invoice-num"><?= $order['nomor_pesanan']; ?></div>
                    </div>
                    <span class="status-badge"><?= $order['status']; ?></span>
                </div>

                <div class="card-main">
                    <div class="item-details">
                        <?php if ($first_item): ?>
                            <img src="../assets/images/<?= $first_item['gambar']; ?>" onerror="this.src='https://placehold.co/120x120?text=FoodOrder'">
                            <div class="item-info">
                                <h3><?= $first_item['nama_barang']; ?></h3>
                                <p><?= $total_barang; ?> Barang x Rp <?= number_format($first_item['harga'], 0, ',', '.'); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="price-info">
                        <p>Total Belanja</p>
                        <div class="total-price">Rp <?= number_format($order['total_belanja'], 0, ',', '.'); ?></div>
                    </div>
                </div>

                <div class="card-actions">
                    <button class="btn-detail" onclick="showDetail('<?= $order['nomor_pesanan']; ?>', '<?= formatTanggalIndo($order['tanggal']); ?>', '<?= mysqli_real_escape_string($conn, $order['catatan']); ?>', 'Rp <?= number_format($order['total_belanja'], 0, ',', '.'); ?>')">Lihat Detail</button>
                    
                    <a href="?action=reorder&order_id=<?= $order['id']; ?>" class="btn-reorder">Beli Lagi</a>
                </div>
            </div>
    <?php
        }
    } else {
    ?>
        <div class="empty-history">
            <h2>Belum ada riwayat transaksi nih... 📋</h2>
            <p style="margin-top: 10px; color:#888;">Semua pesanan yang kamu beli nanti akan terekam otomatis di sini.</p>
        </div>
    <?php } ?>
</div>

<script>

function showDetail(invoice, tanggal, catatan, total) {
    let cleanCatatan = catatan ? catatan : "Tidak ada catatan";
    alert(
        "=== DETAIL TRANSAKSI FOODORDER ===\n\n" +
        "Nomor Invoice : " + invoice + "\n" +
        "Tanggal Beli  : " + tanggal + "\n" +
        "Catatan       : \"" + cleanCatatan + "\"\n\n" +
        "--------------------------------------\n" +
        "TOTAL BAYAR   : " + total
    );
}
</script>
<?php include '../footer.php'; ?>
</body>
</html>