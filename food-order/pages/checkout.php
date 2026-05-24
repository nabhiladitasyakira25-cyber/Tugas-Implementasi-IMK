<?php
session_start();
include '../config/koneksi.php';


if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: home.php");
    exit;
}

$foods_manual = [
    1 => ["Ramen Jepang","35000","ramen.jpg"],
    2 => ["Takoyaki","22000","takoyaki.jpg"],
    3 => ["Croffle Ice Cream","28000","croffle.jpg"],
    4 => ["Es Kopi Susu","18000","kopi.jpg"],
    5 => ["Brown Sugar Boba","25000","boba.jpg"],
    6 => ["Ayam Geprek","27000","geprek.jpg"],
    7 => ["Nasi Goreng","24000","nasgor.jpg"],
    8 => ["Kebab Premium","30000","kebab.jpg"],
    9 => ["Spaghetti Carbonara","42000","spaghetti.jpg"],
    10 => ["Hotdog Mozzarella","26000","hotdog.jpg"],
    11 => ["Tteokbokki","32000","tteokbokki.jpg"],
    12 => ["French Fries","17000","fries.jpg"],
    13 => ["Sate Taichan","29000","taichan.jpg"],
    14 => ["Cheese Cake","34000","cake.jpg"],
    15 => ["Mojito Fresh","20000","mojito.jpg"],
    16 => ["Rice Bowl Sambal","28000","ricebowl.jpg"],
    17 => ["Burger Smoke Beef","38000","burger2.jpg"],
    18 => ["Pizza Beef","55000","pizza2.jpg"],
    19 => ["Milkshake Oreo","23000","milkshake.jpg"],
    20 => ["Ice Matcha","21000","matcha2.jpg"]
];

$catatan = isset($_POST['catatan']) ? mysqli_real_escape_string($conn, $_POST['catatan']) : '';


$tanggal_sekarang = date('Y-m-d');
$tanggal_invoice = date('Ymd');
$angka_acak = rand(10000, 99999);
$nomor_pesanan = "INV/" . $tanggal_invoice . "/FO/" . $angka_acak;

$total_belanja = 0;
$items_to_save = [];


foreach ($_SESSION['cart'] as $id => $qty) {
    $data_food = null;
    
    if (strpos($id, 'manual_') !== false) {
        $manual_id = (int) str_replace('manual_', '', $id);
        if (isset($foods_manual[$manual_id])) {
            $data_food = [
                'id' => $id,
                'nama' => $foods_manual[$manual_id][0],
                'harga' => $foods_manual[$manual_id][1],
                'gambar' => $foods_manual[$manual_id][2]
            ];
        }
    } else {
        $query = mysqli_query($conn, "SELECT * FROM foods WHERE id='$id'");
        $food_db = mysqli_fetch_assoc($query);
        if ($food_db) {
            $data_food = [
                'id' => $food_db['id'],
                'nama' => $food_db['nama'],
                'harga' => $food_db['harga'],
                'gambar' => $food_db['gambar']
            ];
        }
    }

    if ($data_food) {
        $total_belanja += ($data_food['harga'] * $qty);
        $data_food['qty'] = $qty;
        $items_to_save[] = $data_food;
    }
}


mysqli_query($conn, "INSERT INTO orders (nomor_pesanan, tanggal, catatan, total_belanja, status) VALUES ('$nomor_pesanan', '$tanggal_sekarang', '$catatan', '$total_belanja', 'Selesai')");
$order_id = mysqli_insert_id($conn);


foreach ($items_to_save as $item) {
    $f_id = $item['id'];
    $f_nama = mysqli_real_escape_string($conn, $item['nama']);
    $f_harga = $item['harga'];
    $f_qty = $item['qty'];
    $f_gambar = $item['gambar'];

    mysqli_query($conn, "INSERT INTO order_items (order_id, food_id, nama_barang, harga, qty, gambar) VALUES ('$order_id', '$f_id', '$f_nama', '$f_harga', '$f_qty', '$f_gambar')");
}

$_SESSION['cart'] = [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Berhasil - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f5f5f5; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; }
        .modal-box { background: white; width: 90%; max-width: 480px; padding: 40px 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.15); animation: popIn 0.3s ease-in-out; }
        @keyframes popIn { 0% { transform: scale(0.8); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
        .success-icon { width: 80px; height: 80px; border: 4px solid #2ecc71; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px auto; color: #2ecc71; font-size: 40px; background: #f4fbf7; }
        .modal-box h2 { font-size: 24px; color: #333; margin-bottom: 20px; }
        .order-details { color: #555; font-size: 15px; line-height: 1.6; margin-bottom: 30px; }
        .order-number { font-weight: 600; color: #222; display: block; margin-top: 5px; margin-bottom: 10px; font-size: 16px; background: #f9f9f9; padding: 8px 12px; border-radius: 10px; border: 1px dashed #ddd; }
        .btn-ok { background: #2ecc71; color: white; border: none; padding: 12px 45px; font-size: 16px; font-weight: 600; border-radius: 10px; cursor: pointer; transition: 0.2s; }
        .btn-ok:hover { background: #27ae60; }
    </style>
</head>
<body>

<div class="modal-overlay">
    <div class="modal-box">
        <div class="success-icon">✓</div>
        <h2>Pesanan Berhasil!</h2>
        <div class="order-details">
            Nomor Pesanan:
            <span class="order-number"><?= $nomor_pesanan; ?></span>
            Pesanan Anda sedang diproses.<br>Silakan tunggu notifikasi selanjutnya.
        </div>
        <button onclick="window.location.href='history.php'" class="btn-ok">OK</button>
    </div>
</div>

</body>
</html>