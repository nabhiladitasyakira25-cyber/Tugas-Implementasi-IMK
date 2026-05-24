<?php include '../navbar.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f5f5;
            color: #333;
        }

        .about-container {
            width: 85%;
            max-width: 1000px;
            margin: 50px auto;
        }

        
        .about-hero {
            background: #6a0dad;
            border-radius: 20px;
            padding: 50px 40px;
            color: white;
            text-align: center;
            box-shadow: 0 10px 20px rgba(106, 13, 173, 0.15);
            margin-bottom: 40px;
        }

        .about-hero h1 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .about-hero p {
            font-size: 16px;
            color: #f0e4ff;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Grid Dua Kolom Visi Misi */
        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .about-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 6px solid #6a0dad;
        }

        .about-card h3 {
            font-size: 22px;
            color: #6a0dad;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .about-card p {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
        }

        
        .features-section {
            text-align: center;
            margin-bottom: 50px;
        }

        .features-section h2 {
            font-size: 28px;
            color: #6a0dad;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .feature-item {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .feature-item:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
            display: inline-block;
        }

        .feature-item h4 {
            font-size: 18px;
            color: #333;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .feature-item p {
            font-size: 13px;
            color: #777;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<div class="about-container">
    
    <div class="about-hero">
        <h1>Tentang FoodOrder</h1>
        <p>Solusi terbaik dan tercepat untuk memesan makanan kuliner favoritmu langsung sampai ke depan pintu rumah.</p>
    </div>

    <div class="about-grid">
        <div class="about-card">
            <h3>🎯 Visi Kami</h3>
            <p>Menjadi platform layanan pesan-antar makanan nomor satu yang mengutamakan kualitas hidangan, kecepatan pengiriman, serta memberikan pengalaman terbaik bagi setiap pelanggan.</p>
        </div>
        <div class="about-card">
            <h3>🚀 Misi Kami</h3>
            <p>Membantu menghubungkan pecinta kuliner dengan berbagai merchant makanan terbaik, menyajikan kemudahan transaksi digital, serta mendukung pertumbuhan bisnis kuliner lokal secara digital.</p>
        </div>
    </div>

    <div class="features-section">
        <h2>Kenapa Memilih FoodOrder?</h2>
        
        <div class="features-grid">
            
            <div class="feature-item">
                <div class="feature-icon">🚀</div>
                <h4>Pengiriman Cepat</h4>
                <p>Makanan diantar dalam keadaan hangat dan siap saji kurang dari 30 menit.</p>
            </div>

            <div class="feature-item">
                <div class="feature-icon">🍔</div>
                <h4>Menu Beragam</h4>
                <p>Pilihan ribuan menu makanan dan minuman dari mitra restoran terbaik.</p>
            </div>

            <div class="feature-item">
                <div class="feature-icon">💳</div>
                <h4>Pembayaran Mudah</h4>
                <p>Mendukung berbagai metode pembayaran instan dan e-wallet digital.</p>
            </div>

        </div>
    </div>

</div>
<?php include '../footer.php'; ?>
</body>
</html>