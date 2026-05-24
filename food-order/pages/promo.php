<?php include '../navbar.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo Spesial - FoodOrder</title>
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
        }

        .promo-container {
            width: 90%;
            margin: 40px auto;
        }

        .promo-title {
            font-size: 35px;
            color: #6a0dad;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .promo-subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
        }


        .promo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .promo-card {
            background: #7b1fa2; 
            border-left: 10px solid #ffd700; 
            border-radius: 20px;
            padding: 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 20px rgba(106, 13, 173, 0.15);
            transition: 0.3s;
        }

        .promo-card.dark {
            background: #4a148c; 
            border-left: 10px solid #00e676; 
        }

        .promo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(106, 13, 173, 0.25);
        }

        .badge {
            background: #ffd700;
            color: #333;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 12px;
        }

        .promo-card.dark .badge {
            background: #00e676;
            color: #fff;
        }

        .promo-info h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            color: #ffffff;
        }

        .promo-info p {
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 20px;
            color: #f0e4ff;
        }

        .code-box {
            background: rgba(0, 0, 0, 0.2);
            border: 2px dashed #ffffff;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            letter-spacing: 1px;
            display: inline-block;
            text-align: center;
        }

        .promo-value {
            font-size: 65px;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1;
            padding-left: 15px;
        }
    </style>
</head>
<body>

<div class="promo-container">
    <h1 class="promo-title">🎁 Promo Menarik Untukmu</h1>
    <p class="promo-subtitle">Makin hemat makan enak setiap hari pakai kode voucher di bawah ini!</p>
    
    <div class="promo-grid">
        
        <div class="promo-card">
            <div class="promo-info">
                <span class="badge">PENGGUNA BARU</span>
                <h2>Diskon 50% Spesial</h2>
                <p>*Maks. potongan Rp 20.000, Min. belanja Rp 40.000</p>
                <div class="code-box">KODE: FOODGO50</div>
            </div>
            <div class="promo-value">50%</div>
        </div>

        <div class="promo-card dark">
            <div class="promo-info">
                <span class="badge">GRATIS ONGKIR</span>
                <h2>Bebas Ongkir Instan</h2>
                <p>*Khusus pengiriman radius 5 KM dengan e-wallet</p>
                <div class="code-box">KODE: FREESHIP</div>
            </div>
            <div class="promo-value">🚚</div>
        </div>

    </div>
</div>
<?php include '../footer.php'; ?>
</body>
</html>