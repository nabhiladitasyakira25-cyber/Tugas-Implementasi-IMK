<?php
session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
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

# TAMBAH QTY
if(isset($_GET['plus'])){
    $id = $_GET['plus'];
    $_SESSION['cart'][$id]++;
    header("Location: cart.php");
    exit;
}

# KURANG QTY
if(isset($_GET['minus'])){
    $id = $_GET['minus'];
    if($_SESSION['cart'][$id] > 1){
        $_SESSION['cart'][$id]--;
    }
    header("Location: cart.php");
    exit;
}

# HAPUS ITEM
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

# TAMBAH KE CART
if(isset($_GET['id']) && isset($_GET['qty'])){
    $raw_id = $_GET['id'];
    $qty = (int) $_GET['qty'];

    if(strpos($raw_id, 'manual_') !== false || (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'source=manual') !== false)) {
        $id = (strpos($raw_id, 'manual_') !== false) ? $raw_id : 'manual_' . $raw_id;
    } else {
        $id = $raw_id;
    }

    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id] += $qty;
    }else{
        $_SESSION['cart'][$id] = $qty;
    }
    header("Location: cart.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body{ background:#f5f5f5; }
        .cart-container{ width:90%; max-width:900px; margin:40px auto; }
        .cart-title{ font-size:35px; margin-bottom:30px; font-weight:bold; color: #333; }
        .cart-item{ background:white; border-radius:20px; padding:20px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 5px 15px rgba(0,0,0,0.05); border: 1px solid #eaeaea; }
        .cart-left{ display:flex; gap:20px; align-items:center; }
        .cart-left img{ width:120px; height:120px; object-fit:cover; border-radius:20px; }
        .cart-info h3{ font-size:22px; margin-bottom:10px; color: #333; }
        .price{ color:#6a0dad; font-size:20px; font-weight:bold; margin-bottom:15px; }
        .qty-box{ display:flex; align-items:center; gap:15px; }
        .qty-btn{ width:40px; height:40px; border-radius:50%; border:none; background:#f3e8ff; color:#6a0dad; font-size:20px; font-weight:bold; cursor:pointer; text-decoration:none; display:flex; align-items:center; justify-content:center; transition: 0.2s; }
        .qty-btn:hover{ background:#6a0dad; color:white; }
        .qty-number{ font-size:20px; font-weight:bold; color: #333; }
        .remove-btn{ width:40px; height:40px; border-radius:50%; background:#ffebee; color:red; text-decoration:none; display:flex; align-items:center; justify-content:center; font-size:22px; font-weight:bold; transition: 0.2s; }
        .remove-btn:hover{ background:red; color:white; }
        
        .summary{ background:white; border-radius:20px; padding:30px; margin-top:30px; box-shadow:0 5px 15px rgba(0,0,0,0.05); border: 1px solid #eaeaea; }
        .instruction{ width:100%; height:120px; border-radius:20px; border:1px solid #ddd; padding:20px; font-size:16px; margin-top:15px; margin-bottom:30px; resize:none; }
        
        /* CSS UNTUK METODE PEMBAYARAN */
        .payment-select{
            width: 100%;
            height: 55px;
            border-radius: 15px;
            border: 1px solid #ddd;
            padding: 0 20px;
            font-size: 16px;
            margin-top: 5px;
            margin-bottom: 30px;
            background-color: white;
            color: #333;
            cursor: pointer;
            outline: none;
            transition: 0.3s;
            appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg fill='%236a0dad' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
            background-repeat: no-repeat;
            background-position: right 20px center;
        }
        .payment-select:focus {
            border-color: #6a0dad;
            box-shadow: 0 0 0 2px rgba(106, 13, 173, 0.1);
        }

        .total{ display:flex; justify-content:space-between; align-items:center; font-size:28px; font-weight:bold; margin-bottom:30px; color: #333; }
        .total span:last-child { color: #6a0dad; }
        .checkout-btn{ width:100%; background:#6a0dad; color:white; padding:18px; border-radius:15px; text-decoration:none; display:block; text-align:center; font-size:20px; font-weight:bold; margin-bottom:20px; transition:0.3s; box-shadow: 0 4px 12px rgba(106, 13, 173, 0.2); }
        .checkout-btn:hover{ background:#5700b3; transform: translateY(-2px); }
        .back-btn{ width:100%; background:#f3f3f3; color:#555; padding:18px; border-radius:15px; text-decoration:none; display:block; text-align:center; font-size:18px; font-weight:bold; transition: 0.2s; border: 1px solid #e0e0e0; }
        .back-btn:hover { background: #ebebeb; }
        .empty{ background:white; padding:50px; border-radius:20px; text-align:center; border: 1px solid #eaeaea; }
    </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="cart-container">

    <h1 class="cart-title">
        <?= count($_SESSION['cart']); ?> Item di Keranjang
    </h1>

<?php
if(count($_SESSION['cart']) > 0){
    foreach($_SESSION['cart'] as $id => $qty){
        $data = null;

        if (strpos($id, 'manual_') !== false) {
            $manual_id = (int) str_replace('manual_', '', $id);
            if (isset($foods_manual[$manual_id])) {
                $data = [
                    'nama' => $foods_manual[$manual_id][0],
                    'harga' => $foods_manual[$manual_id][1],
                    'gambar' => $foods_manual[$manual_id][2]
                ];
            }
        } else {
            $query = mysqli_query($conn, "SELECT * FROM foods WHERE id='$id'");
            $data = mysqli_fetch_assoc($query);
        }

        if($data){
            $subtotal = $data['harga'] * $qty;
            $total += $subtotal;
?>

<div class="cart-item">
    <div class="cart-left">
        <img src="../assets/images/<?= $data['gambar']; ?>" onerror="this.src='https://placehold.co/120x120?text=FoodOrder'">
        <div class="cart-info">
            <h3><?= $data['nama']; ?></h3>
            <div class="price">
                Rp <?= number_format($data['harga'], 0, ',', '.'); ?>
            </div>
            <div class="qty-box">
                <a href="?minus=<?= $id; ?>" class="qty-btn">-</a>
                <div class="qty-number"><?= $qty; ?></div>
                <a href="?plus=<?= $id; ?>" class="qty-btn">+</a>
            </div>
        </div>
    </div>
    <a href="?remove=<?= $id; ?>" class="remove-btn">×</a>
</div>

<?php
        }
    }
?>

<form action="checkout.php" method="POST" class="summary">
    <h2>Catatan Pesanan</h2>
    <textarea name="catatan" class="instruction" placeholder="Tambahkan catatan pesanan..."></textarea>

    <h2 style="margin-top: 5px;">Metode Pembayaran</h2>
    <select name="payment_method" class="payment-select" required>
        <option value="" disabled selected>— Pilih Metode Pembayaran —</option>
        <option value="cod">💵 Cash on Delivery (COD)</option>
        <option value="gopay">📱 GoPay</option>
        <option value="ovo">📱 OVO</option>
        <option value="dana">📱 DANA</option>
        <option value="transfer_bank">🏦 Transfer Bank (BCA/Mandiri)</option>
    </select>

    <div class="total">
        <span>Total:</span>
        <span>Rp <?= number_format($total, 0, ',', '.'); ?></span>
    </div>
    
    <button type="submit" class="checkout-btn" style="border:none; width:100%; cursor:pointer;">Checkout</button>
    <a href="home.php" class="back-btn">Back To Home</a>
</form>

<?php
}else{
?>

<div class="empty">
    <h2>Keranjang Masih Kosong 😢</h2>
    <br>
    <a href="home.php" class="checkout-btn">Belanja Sekarang</a>
</div>

<?php } ?>

</div>
<?php include '../footer.php'; ?>
</body>
</html>