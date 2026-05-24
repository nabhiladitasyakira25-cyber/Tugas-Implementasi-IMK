<div class="sidebar">
    <h2>🛠️ Admin Panel</h2>
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
    <a href="kelola_menu.php" class="<?= basename($_SERVER['PHP_SELF']) == 'kelola_menu.php' ? 'active' : ''; ?>">Kelola Menu Makanan</a>
    <a href="pesanan_masuk.php" class="<?= basename($_SERVER['PHP_SELF']) == 'pesanan_masuk.php' ? 'active' : ''; ?>">Pesanan Masuk</a>
    <a href="data_pengguna.php" class="<?= basename($_SERVER['PHP_SELF']) == 'data_pengguna.php' ? 'active' : ''; ?>">Data Pengguna</a>
    <a href="../pages/logout.php" class="logout-link">Keluar Sistem</a>
</div>