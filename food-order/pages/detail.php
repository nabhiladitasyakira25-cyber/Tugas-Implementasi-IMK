<?php
session_start();
include '../config/koneksi.php';

$foods_manual = [
    1 => ["Ramen Jepang","35000","ramen.jpg","Mie ramen khas Jepang dengan kuah kaldu gurih yang kental, disajikan dengan topping telur rebus setengah matang, irisan daging ayam empuk, daun bawang segar, dan nori."],
    2 => ["Takoyaki","22000","takoyaki.jpg","Camilan bulat khas Osaka Jepang dengan tekstur lembut di dalam dan garing di luar, diisi potongan gurita segar, disiram saus takoyaki, mayonnaise, dan taburan katsuobushi."],
    3 => ["Croffle Ice Cream","28000","croffle.jpg","Perpaduan croissant dan waffle yang renyah dan caramelized, disajikan hangat dengan satu scoop ice cream vanilla lembut di atasnya dan siraman sirup cokelat."],
    4 => ["Es Kopi Susu","18000","kopi.jpg","Racikan kopi espresso premium pilihan yang dipadukan dengan susu segar creamy dan manisnya gula aren murni. Cocok untuk menemani hari santai Anda."],
    5 => ["Brown Sugar Boba","25000","boba.jpg","Miniman susu segar premium yang dipadukan dengan sirup boba brown sugar yang manis dan kenyal sempurna, memberikan sensasi legit di setiap sedotan."],
    6 => ["Ayam Geprek","27000","geprek.jpg","Ayam goreng tepung renyah berbalut bumbu krispi yang digeprek dengan sambal korek bawang super pedas. Disajikan hangat lengkap dengan nasi putih."],
    7 => ["Nasi Goreng","24000","nasgor.jpg","Nasi goreng bumbu warisan dengan aroma smokey yang khas, dilengkapi dengan suwiran ayam, telur mata sapi, kerupuk udang, dan irisan timun tomat segar."],
    8 => ["Kebab Premium","30000","kebab.jpg","Tortila panggang renyah berisi irisan daging sapi kebab melimpah, sayuran segar, saus tomat, saus sambal, dan mayonnaise premium yang lumer."],
    9 => ["Spaghetti Carbonara","42000","spaghetti.jpg","Pasta spaghetti klasik yang dimasak dengan saus krim keju super creamy, bertabur potongan smoked beef renyah dan keju parmesan parut di atasnya."],
    10 => ["Hotdog Mozzarella","26000","hotdog.jpg","Roti hotdog lembut dengan sosis sapi premium di dalamnya, diselimuti dengan keju mozzarella lumer yang mulur dan siraman saus mustard-mayo."],
    11 => ["Tteokbokki","32000","tteokbokki.jpg","Kue beras khas Korea bertenggang kenyal yang dimasak dalam balutan saus gochujang pedas manis meresap, disajikan dengan odeng dan taburan wijen."],
    12 => ["French Fries","17000","fries.jpg","Kentang goreng potongan tebal yang digoreng hingga kuning keemasan, menghasilkan tekstur garing di luar dan lembut di dalam dengan taburan garam gurih."],
    13 => ["Sate Taichan","29000","taichan.jpg","Sate daging dada ayam tanpa kulit yang dibakar putih bersih, disajikan dengan kucuran jeruk nipis dan sambal ulek taichan pedas asam yang segar."],
    14 => ["Cheese Cake","34000","cake.jpg","Kue keju bertekstur sangat lembut dan lumer di mulut, dilapisi dengan remahan biskuit mentega gurih di bagian bawah dan selai strawberry di atasnya."],
    15 => ["Mojito Fresh","20000","mojito.jpg","Minuman mocktail segar hasil perpaduan air soda, sirup mint murni, perasan jeruk nipis asli, dan daun mint segar yang ditumbuk kasar."],
    16 => ["Rice Bowl Sambal","28000","ricebowl.jpg","Nasi putih hangat dalam mangkuk dengan topping ayam pop-corn krispi tanpa tulang yang disiram sambal matah khas Bali yang wangi dan pedas segar."],
    17 => ["Burger Smoke Beef","38000","burger2.jpg","Burger premium dengan bun lembut, dilengkapi dengan daging patty sapi tebal, lembaran smoked beef renyah, keju cheddar lumer, dan sayuran segar."],
    18 => ["Pizza Beef","55000","pizza2.jpg","Pizza ukuran personal dengan crust empuk bertepi krispi, diberi topping saus tomat homemade, potongan daging sapi cincang, sosis, dan full keju mozzarella."],
    19 => ["Milkshake Oreo","23000","milkshake.jpg","Minuman susu kocok dingin bertekstur kental hasil blender dari ice cream vanilla premium, susu murni, dan remahan biskuit Oreo yang melimpah."],
    20 => ["Ice Matcha","21000","matcha2.jpg","Minuman susu segar yang dipadukan dengan bubuk matcha ugi Jepang asli berkualtias tinggi, menghasilkan cita rasa teh hijau yang pekat, otentik, dan tidak enek."]
];

if (isset($_GET['add_favorite'])) {
    $fav_id = $_GET['add_favorite'];
    
    if (!isset($_SESSION['favorite'])) {
        $_SESSION['favorite'] = [];
    }

    if (isset($_GET['source']) && $_GET['source'] == 'manual') {
        $final_fav_id = 'manual_' . $fav_id;
    } else {
        $final_fav_id = $fav_id;
    }


    if (!in_array($final_fav_id, $_SESSION['favorite'])) {
        $_SESSION['favorite'][] = $final_fav_id;
    }

   
    header("Location: favorite.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    if (isset($_GET['source']) && $_GET['source'] == 'manual') {
        if (isset($foods_manual[$id])) {
            $data = [
                'nama' => $foods_manual[$id][0],
                'harga' => $foods_manual[$id][1],
                'gambar' => $foods_manual[$id][2],
                'deskripsi' => $foods_manual[$id][3]
            ];
        }
    } else {
        $query = mysqli_query($conn, "SELECT * FROM foods WHERE id='$id'");
        $data = mysqli_fetch_assoc($query);
    }
}

if (!$data) {
    echo "<script>alert('Data makanan tidak ditemukan!'); window.location.href='home.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Menu - <?= $data['nama']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f5f5f5; }
        
        .detail-container {
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
            background: white;
            border-radius: 30px;
            padding: 40px;
            display: flex;
            gap: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #eaeaea;
        }

        .detail-left {
            flex: 1;
        }

        .detail-left img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .detail-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .detail-right h1 {
            font-size: 36px;
            color: #333;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .detail-right .price {
            font-size: 28px;
            color: #6a0dad;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .detail-right .description {
            font-size: 16px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .qty-selector {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .qty-selector span {
            font-size: 16px;
            font-weight: 500;
            color: #444;
        }

        .qty-input {
            width: 80px;
            height: 45px;
            border-radius: 10px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #333;
            outline: none;
        }

        .action-box {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-cart {
            flex: 2;
            background: #6a0dad;
            color: white;
            padding: 15px;
            border-radius: 12px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(106, 13, 173, 0.2);
        }

        .btn-cart:hover {
            background: #5700b3;
            transform: translateY(-2px);
        }

    
        .btn-fav {
            flex: 1;
            background: #fff0f5;
            color: #d32f2f;
            padding: 15px;
            border-radius: 12px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
            border: 1px solid #ffcdd2;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .btn-fav:hover {
            background: #d32f2f;
            color: white;
            transform: translateY(-2px);
        }

        .btn-back {
            background: #f3f3f3;
            color: #555;
            padding: 15px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: 0.2s;
            border: 1px solid #e0e0e0;
        }

        .btn-back:hover {
            background: #ebebeb;
        }

        @media (max-width: 768px) {
            .detail-container { flex-direction: column; padding: 20px; }
            .detail-left img { height: 280px; }
            .action-box { flex-direction: column; width: 100%; }
            .btn-cart, .btn-fav, .btn-back { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="detail-container">
    
    <div class="detail-left">
        <img src="../assets/images/<?= $data['gambar']; ?>" onerror="this.src='https://placehold.co/500x400?text=FoodOrder'">
    </div>
    
    <div class="detail-right">
        <h1><?= $data['nama']; ?></h1>
        <div class="price">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></div>
        <p class="description"><?= $data['deskripsi']; ?></p>
        
        <div class="qty-selector">
            <span>Jumlah Pesanan:</span>
            <input type="number" id="qty" class="qty-input" value="1" min="1">
        </div>
        
        <div class="action-box">
            <a href="#" onclick="addToCart(<?= $id; ?>)" class="btn-cart">🛒 Ke Keranjang</a>
            
            <a href="?add_favorite=<?= $id; ?><?= (isset($_GET['source']) && $_GET['source'] == 'manual') ? '&source=manual' : ''; ?>" class="btn-fav">
                ❤️ Favorit
            </a>

            <a href="javascript:history.back()" class="btn-back">Kembali</a>
        </div>
    </div>
</div>

<script>
function addToCart(id){
    let qty = document.getElementById('qty').value;
    const urlParams = new URLSearchParams(window.location.search);
    let finalId = id;
    
    if(urlParams.get('source') === 'manual') {
        finalId = 'manual_' + id;
    }
    window.location.href = "cart.php?id=" + finalId + "&qty=" + qty;
}
</script>

</body>
</html>