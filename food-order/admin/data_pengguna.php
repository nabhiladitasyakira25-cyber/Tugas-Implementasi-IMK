<?php
session_start();

if (file_exists('../config/koneksi.php')) {
    include '../config/koneksi.php';
} else {
    die("Error: File koneksi.php tidak ditemukan!");
}

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$nama_file_ini = basename($_SERVER['PHP_SELF']);

if (isset($_GET['action']) && $_GET['action'] == 'hapus_user' && isset($_GET['id'])) {
    $id_hapus = intval($_GET['id']);
    $user_aktif = $_SESSION['user']; 
    
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id_hapus'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $data_user = mysqli_fetch_assoc($cek_user);

        if ($data_user['username'] == $user_aktif) {
            echo "<script>alert('Gagal! Anda tidak bisa menghapus akun admin yang sedang digunakan saat ini.'); window.location.href='$nama_file_ini';</script>";
            exit;
        }

        $delete = mysqli_query($conn, "DELETE FROM users WHERE id = '$id_hapus'");

        if ($delete) {
            echo "<script>alert('Akun pengguna " . $data_user['username'] . " berhasil dihapus!'); window.location.href='$nama_file_ini';</script>";
            exit;
        } else {
            die("Error Saat Menghapus: " . mysqli_error($conn));
        }
    } else {
        echo "<script>alert('Gagal! Data pengguna tidak ditemukan.'); window.location.href='$nama_file_ini';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Pengguna - FoodOrder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>

    <?php 
    if (file_exists('sidebar.php')) {
        include 'sidebar.php'; 
    }
    ?>

    <div class="main-content">
        <div class="welcome-box">
            <h1>Kelola Pengguna 👥</h1>
            <p>Manajemen data akun pelanggan dan hak akses role user sistem.</p>
        </div>

        <div class="content-section">
            <h2>📋 Daftar Akun Pengguna</h2>
            <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f8f9fa; text-align: left; border-bottom: 2px solid #ddd;">
                        <th style="padding: 12px 10px;">ID</th>
                        <th style="padding: 12px 10px;">Username</th>
                        <th style="padding: 12px 10px;">Email</th>
                        <th style="padding: 12px 10px;">Role</th>
                        <th style="padding: 12px 10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
                    
                    if (mysqli_num_rows($users) > 0) {
                        while ($u = mysqli_fetch_assoc($users)) {
                    ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px 10px;"><?= $u['id']; ?></td>
                                <td style="padding: 12px 10px;"><code><?= htmlspecialchars($u['username']); ?></code></td>
                                <td style="padding: 12px 10px;"><?= htmlspecialchars($u['email']); ?></td>
                                <td style="padding: 12px 10px;">
                                    <span style="padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500; background: <?= $u['role'] === 'admin' ? '#ffeaa7' : '#dff9fb'; ?>; color: <?= $u['role'] === 'admin' ? '#d63031' : '#0984e3'; ?>;">
                                        <?= htmlspecialchars($u['role']); ?>
                                    </span>
                                </td>
                                <td style="padding: 12px 10px;">
                                    <a href="<?= $nama_file_ini; ?>?action=hapus_user&id=<?= $u['id']; ?>" 
                                       style="background: #e74c3c; color: white; padding: 6px 12px; text-decoration: none; border-radius: 6px; font-size: 13px; display: inline-block; font-weight: 500;"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus akun <?= htmlspecialchars($u['username']); ?>?')">
                                       Hapus
                                    </a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 15px; color: #7f8c8d;'>Belum ada data pengguna di database.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>