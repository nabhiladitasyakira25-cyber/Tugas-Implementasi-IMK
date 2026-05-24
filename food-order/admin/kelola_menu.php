<?php
session_start();

include '../config/koneksi.php';


if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}


if (isset($_POST['tambah_menu'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_makanan']);
    $harga = intval($_POST['harga']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']); 
    
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $error = $_FILES['gambar']['error'];

    if ($error === 0) {
        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensi_gambar = explode('.', $nama_gambar);
        $ekstensi_gambar = strtolower(end($ekstensi_gambar));

        if (in_array($ekstensi_gambar, $ekstensi_valid)) {

            $nama_gambar_baru = uniqid() . '.' . $ekstensi_gambar;
            $target_dir = '../assets/images/' . $nama_gambar_baru;

            if (move_uploaded_file($tmp_name, $target_dir)) {
                
                
                $insert = mysqli_query($conn, "INSERT INTO foods (nama, harga, gambar, deskripsi) VALUES ('$nama', '$harga', '$nama_gambar_baru', '$deskripsi')");

                if ($insert) {
                    echo "<script>alert('Menu makanan baru berhasil disimpan!'); window.location.href='kelola_menu.php';</script>";
                    exit;
                } else {
                    echo "<script>alert('Gagal menyimpan ke database: " . mysqli_error($conn) . "');</script>";
                }
            } else {
                echo "<script>alert('Gagal memindahkan file gambar ke folder assets/images/!');</script>";
            }
        } else {
            echo "<script>alert('Format file salah! Harus JPG, JPEG, PNG, atau WEBP.');</script>";
        }
    } else {
        echo "<script>alert('Wajib memilih file gambar menu makanan!');</script>";
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'hapus_menu' && isset($_GET['id'])) {
    $id_hapus = intval($_GET['id']);
    
    $cari_gambar = mysqli_query($conn, "SELECT gambar FROM foods WHERE id = '$id_hapus'");
    $data_gambar = mysqli_fetch_assoc($cari_gambar);
    if (!empty($data_gambar['gambar']) && file_exists('../assets/images/' . $data_gambar['gambar'])) {
        unlink('../assets/images/' . $data_gambar['gambar']);
    }

    mysqli_query($conn, "DELETE FROM foods WHERE id = '$id_hapus'");
    echo "<script>alert('Menu makanan berhasil dihapus!'); window.location.href='kelola_menu.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Menu - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_admin.css">
    <style>
        
        .img-preview { 
            width: 70px; 
            height: 70px; 
            object-fit: cover; 
            border-radius: 8px; 
            border: 2px solid #edf2f7; 
        }
        input[type="file"] { 
            padding: 7px !important; 
            background: #fff; 
            cursor: pointer; 
        }
        .form-grid-custom { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 15px; 
            margin-bottom: 15px; 
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="welcome-box">
            <h1>Kelola Menu Makanan 🍔</h1>
            <p>Tambah menu kuliner baru dari file gambar laptop atau bersihkan produk yang sudah habis.</p>
        </div>

        <div class="content-section" style="margin-bottom: 30px;">
            <h2>➕ Tambah Menu Makanan Baru (Create)</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid-custom">
                    <div class="form-group">
                        <label>Nama Makanan / Minuman</label>
                        <input type="text" name="nama_makanan" placeholder="Contoh: Ramen Kuah Pedas" required>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" placeholder="Contoh: 35000" required>
                    </div>
                    <div class="form-group">
                        <label>Pilih File Gambar</label>
                        <input type="file" name="gambar" accept="image/*" required>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px; display: flex; flex-direction: column;">
                    <label style="font-size: 13px; font-weight: 500; margin-bottom: 5px; color: #555;">Deskripsi Detail Menu</label>
                    <textarea name="deskripsi" rows="3" placeholder="Tulis rincian komposisi rasa atau porsi makanan di sini..." style="padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; font-size: 14px;" required></textarea>
                </div>

                <div style="text-align: right;">
                    <button type="submit" name="tambah_menu" class="btn-submit" style="float: none;">Simpan Menu</button>
                </div>
            </form>
        </div>

        <div class="content-section">
            <h2>📋 Daftar Katalog Produk Makanan</h2>
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Menu</th>
                        <th>Deskripsi Menu</th>
                        <th>Harga Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $foods = mysqli_query($conn, "SELECT * FROM foods ORDER BY id DESC");
                    if (mysqli_num_rows($foods) > 0) {
                        while ($f = mysqli_fetch_assoc($foods)) {
                            
                            $lokasi_gambar = '../assets/images/' . $f['gambar'];
                            $src_gambar = (!empty($f['gambar']) && file_exists($lokasi_gambar)) ? $lokasi_gambar : 'https://placehold.co/100x100?text=No+Image';
                    ?>
                            <tr>
                                <td><img src="<?= $src_gambar; ?>" alt="Menu" class="img-preview"></td>
                                <td><strong><?= htmlspecialchars($f['nama']); ?></strong></td>
                                <td style="max-width: 300px; color: #7f8c8d; font-size: 13px; font-style: italic;">
                                    <?= !empty($f['deskripsi']) ? htmlspecialchars($f['deskripsi']) : '<span style="color:#ccc;">Tidak ada deskripsi</span>'; ?>
                                </td>
                                <td><strong>Rp <?= number_format($f['harga'], 0, ',', '.'); ?></strong></td>
                                <td>
                                    <a href="?action=hapus_menu&id=<?= $f['id']; ?>" class="btn-action btn-danger" onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data produk di dalam database.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>