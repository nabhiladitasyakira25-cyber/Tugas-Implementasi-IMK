<?php 
include '../navbar.php'; 

if (isset($_POST['btn_kirim'])) {
    $nama = $_POST['nama'];
    echo "<script>
            alert('Halo $nama, pesan Anda telah berhasil dikirim ke tim FoodOrder!');
            window.location.href='contact.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - FoodOrder</title>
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

        .contact-container {
            width: 85%;
            max-width: 1000px;
            margin: 50px auto;
        }

        .contact-title {
            font-size: 35px;
            color: #6a0dad;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .contact-subtitle {
            color: #666;
            margin-bottom: 40px;
            font-size: 16px;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .info-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .info-box {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .info-icon {
            font-size: 30px;
            background: #f0e4ff;
            color: #6a0dad;
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-text h4 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }

        .info-text p {
            font-size: 14px;
            color: #666;
        }

        /* Kolom Kanan - Form Box */
        .form-box {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .form-box h3 {
            font-size: 22px;
            color: #6a0dad;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #444;
            margin-bottom: 8px;
        }

        .form-group input, 
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus, 
        .form-group textarea:focus {
            border-color: #6a0dad;
            background: #fff;
        }

        /* Tombol Kirim Ungu Solid */
        .btn-kirim {
            width: 100%;
            background: #6a0dad;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-kirim:hover {
            background: #5700b3;
        }
    </style>
</head>
<body>

<div class="contact-container">
    <h1 class="contact-title">📞 Hubungi Kami</h1>
    <p class="contact-subtitle">Ada pertanyaan atau kendala dengan pesananmu? Jangan ragu untuk menghubungi kami!</p>

    <div class="contact-grid">
        
        <div class="info-column">
            
            <div class="info-box">
                <div class="info-icon">📍</div>
                <div class="info-text">
                    <h4>Alamat Kantor</h4>
                    <p>Jl. Kuliner Raya No. 123, Bandung, Indonesia</p>
                </div>
            </div>

            <div class="info-box">
                <div class="info-icon">✉️</div>
                <div class="info-text">
                    <h4>Email Resmi</h4>
                    <p>support@foodorder.co.id</p>
                </div>
            </div>

            <div class="info-box">
                <div class="info-icon">📞</div>
                <div class="info-text">
                    <h4>Nomor Telepon</h4>
                    <p>+62 812-3456-7890</p>
                </div>
            </div>

        </div>

        <div class="form-box">
            <h3>Kirim Pesan</h3>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama kamu" required>
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email aktif" required>
                </div>

                <div class="form-group">
                    <label for="pesan">Isi Pesan / Keluhan</label>
                    <textarea id="pesan" name="pesan" rows="4" placeholder="Tuliskan pesan atau keluhanmu di sini..." required></textarea>
                </div>

                <button type="submit" name="btn_kirim" class="btn-kirim">Kirim Pesan</button>
            </form>
        </div>

    </div>
</div>
<?php include '../footer.php'; ?>
</body>
</html>