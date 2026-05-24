<?php
session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home - FoodOrder</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .hero-banner {
            position: relative;
            width: 100%;
            height: 450px;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('../assets/images/burger.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 0 20px;
        }

        .hero-banner h2 {
            font-size: 45px;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: 1px;
            font-family: 'Poppins', sans-serif;
        }

        .hero-banner p {
            font-size: 18px;
            color: #e0e0e0;
            margin-bottom: 25px;
            max-width: 650px;
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
        }

        .btn-hero {
            display: inline-block;
            background: #6a0dad;
            color: white;
            padding: 13px 35px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(106, 13, 173, 0.4);
            font-family: 'Poppins', sans-serif;
            border: none;
            cursor: pointer;
        }

        .btn-hero:hover {
            background: #5700b3;
            transform: translateY(-3px);
        }

        .menu-title-center {
            text-align: center;
            margin-top: 40px;
            margin-bottom: 30px;
        }

        .menu-title-center h1 {
            font-size: 32px;
            color: #333;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            display: inline-block;
        }

        .main-footer {
            background-color: #6a0dad;
            padding: 60px 0 20px 0;
            margin-top: 80px;
            font-family: 'Poppins', sans-serif;
        }

        .footer-container {
            width: 85%;
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer-box h3 {
            font-size: 20px;
            color: white;
            margin-bottom: 20px;
            font-weight: 600;
            position: relative;
        }

        .footer-box h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -6px;
            height: 3px;
            width: 40px;
            background-color: #f0e4ff;
            border-radius: 2px;
        }

        .footer-box p {
            font-size: 14px;
            color: #f0e4ff;
            line-height: 1.6;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links li a {
            color: #f0e4ff;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .footer-links li a:hover {
            color: white;
            padding-left: 5px;
            font-weight: 500;
        }

        .footer-contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 14px;
            color: #f0e4ff;
        }

        .footer-socials {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        /* Tombol Buat Lingkaran Logo Medsos */
        .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .social-icon:hover {
            background: white;
            color: #6a0dad;
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 13px;
            color: #dcd0ff;
        }
    </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="hero-banner">
    <h2>Selamat Datang di FoodOrder🍔</h2>
    <p>Rasakan kelezatan kuliner terbaik pilihan kami, dipesan dengan mudah dan diantar cepat langsung ke depan pintu rumah Anda.</p>
    <a href="menu.php" class="btn-hero">Lihat Menu</a>
</div>

<div class="container">

    <div class="menu-title-center">
        <h1> 🌟Menu Unggulan</h1>
    </div>

    <div class="food-grid">

        <?php
        $foods = mysqli_query($conn, "SELECT * FROM foods");
        while($food = mysqli_fetch_assoc($foods)){
        ?>

        <div class="card">
           <img src="../assets/images/<?= $food['gambar']; ?>">
            <div class="card-body">
                <h3><?= $food['nama']; ?></h3>
                <div class="price">
                    Rp <?= number_format($food['harga']); ?>
                </div>
                <a href="detail.php?id=<?= $food['id']; ?>" class="btn">
                    Detail
                </a>
            </div>
        </div>

        <?php } ?>

    </div>

</div>

<footer class="main-footer">
    <div class="footer-container">
        
        <div class="footer-box">
            <h3>🍔 FoodOrder</h3>
            <p style="margin-top: 10px;">Platform andalan pesan-antar makanan online tercepat, praktis, dan menyajikan hidangan berkualitas terbaik dari dapur mitra pilihan kami.</p>
            
            <div class="footer-socials">
                <a href="#" class="social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon" title="Twitter/X"><i class="fab fa-x-twitter"></i></a>
            </div>
        </div>

        <div class="footer-box">
            <h3>Tautan Pintar</h3>
            <ul class="footer-links" style="margin-top: 10px;">
                <li><a href="home.php">Beranda</a></li>
                <li><a href="favorite.php">Menu Favorit</a></li>
                <li><a href="history.php">Riwayat Pesanan</a></li>
                <li><a href="about.php">Tentang Kami</a></li>
                <li><a href="contact.php">Hubungi Kami</a></li>
            </ul>
        </div>

        <div class="footer-box">
            <h3>Hubungi Kami</h3>
            <div style="margin-top: 10px;">
                <div class="footer-contact-item">📍 <span>Jl. Kuliner Raya No. 123, Bandung</span></div>
                <div class="footer-contact-item">📞 <span>+62 812-3456-7890</span></div>
                <div class="footer-contact-item">✉️ <span>support@foodorder.co.id</span></div>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        FoodOrder &copy; 2026. All Rights Reserved.
    </div>
</footer>

</body>
</html>