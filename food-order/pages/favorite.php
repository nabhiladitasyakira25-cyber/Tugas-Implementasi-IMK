<?php
session_start();
include '../config/koneksi.php';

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

if (!isset($_SESSION['favorite'])) {
    $_SESSION['favorite'] = [];
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_hapus = $_GET['id'];
    if (($key = array_search($id_hapus, $_SESSION['favorite'])) !== false) {
        unset($_SESSION['favorite'][$key]);
        $_SESSION['favorite'] = array_values($_SESSION['favorite']);
    }
    header("Location: favorite.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu Favorit Kamu - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f5f5f5; }
        .favorite-container { width: 90%; max-width: 1200px; margin: 40px auto; }
        .favorite-header { margin-bottom: 30px; }
        .favorite-header h1 { font-size: 32px; color: #6a0dad; font-weight: 700; }
        .favorite-header p { color: #666; margin-top: 5px; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px; }
        .menu-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: 1px solid #eaeaea; }
        .menu-image { width: 100%; height: 200px; object-fit: cover; }
        .menu-info { padding: 20px; }
        .menu-info h3 { font-size: 20px; color: #333; margin-bottom: 8px; font-weight: 600; }
        .menu-info .price { color: #6a0dad; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
        .action-box { display: flex; gap: 10px; }
        .btn-detail { flex: 2; background: #6a0dad; color: white; padding: 10px; border-radius: 10px; text-decoration: none; text-align: center; font-size: 14px; }
        .btn-hapus { flex: 1; background: #ffebee; color: #d32f2f; padding: 10px; border-radius: 10px; text-decoration: none; text-align: center; font-size: 14px; border: 1px solid #ffcdd2; }
        .btn-hapus:hover { background: #d32f2f; color: white; }
        .empty-favorite { background: white; padding: 60px; border-radius: 20px; text-align: center; grid-column: 1 / -1; }
    </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="favorite-container">
    <div class="favorite-header">
        <h1>💖 Menu Favorit Kamu</h1>
        <p>Daftar makanan dan minuman yang paling kamu incar!</p>
    </div>

    <div class="menu-grid">
        <?php
        if (!empty($_SESSION['favorite'])) {
            foreach ($_SESSION['favorite'] as $id) {
                $data = null;
                $is_manual = false;

                if (strpos($id, 'manual_') !== false) {
                    $manual_id = (int) str_replace('manual_', '', $id);
                    if (isset($foods_manual[$manual_id])) {
                        $is_manual = true;
                        $data = [
                            'id' => $manual_id,
                            'nama' => $foods_manual[$manual_id][0],
                            'harga' => $foods_manual[$manual_id][1],
                            'gambar' => $foods_manual[$manual_id][2]
                        ];
                    }
                } else {
                    $query = mysqli_query($conn, "SELECT * FROM foods WHERE id='$id'");
                    $data = mysqli_fetch_assoc($query);
                }

                if ($data) {
        ?>
                <div class="menu-card">
                    <img src="../assets/images/<?= $data['gambar']; ?>" class="menu-image" onerror="this.src='https://placehold.co/300x200?text=FoodOrder'">
                    <div class="menu-info">
                        <h3><?= $data['nama']; ?></h3>
                        <div class="price">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></div>
                        
                        <div class="action-box">
                            <a href="detail.php?id=<?= $data['id']; ?><?= $is_manual ? '&source=manual' : ''; ?>" class="btn-detail">Detail</a>
                            <a href="?action=delete&id=<?= $id; ?>" class="btn-hapus" onclick="return confirm('Hapus <?= $data['nama']; ?> dari favorit?')">Hapus</a>
                        </div>
                    </div>
                </div>
        <?php 
                }
            }
        } else { 
        ?>
            <div class="empty-favorite">
                <h2>Belum ada menu favorit nih... 😢</h2>
            </div>
        <?php } ?>
    </div>
</div>
<?php include '../footer.php'; ?>
</body>
</html>