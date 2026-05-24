<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    .main-footer {
        background-color: #6a0dad; 
        color: #ffffff;
        padding: 60px 0 30px 0;
        margin-top: 60px;
        font-family: 'Poppins', sans-serif;
    }
    
    .footer-container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 40px;
    }
    
    .footer-col {
        flex: 1;
        min-width: 250px;
    }
    
    .footer-brand {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .footer-brand span {
        border-bottom: 2px solid #ffffff;
        padding-bottom: 4px;
    }
    
    .footer-desc {
        font-size: 14px;
        line-height: 1.8;
        color: #e2bfff;
        margin-bottom: 25px;
        max-width: 340px;
    }
    
    .footer-socials {
        display: flex;
        gap: 12px;
    }
    
    .social-btn {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 16px;
        transition: all 0.3s ease;
    }
    
    .social-btn:hover {
        background: #ffffff;
        color: #6a0dad;
        transform: translateY(-3px);
    }
    
   
    .footer-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
        position: relative;
        display: inline-block;
    }
    
    .footer-title::after {
        content: '';
        display: block;
        width: 100%;
        height: 2px;
        background-color: #ffffff;
        margin-top: 6px;
    }
    
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li {
        margin-bottom: 12px;
    }
    
    .footer-links li a {
        color: #e2bfff;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.2s ease;
    }
    
    .footer-links li a:hover {
        color: #ffffff;
        padding-left: 6px;
    }
    

    .footer-contact {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-contact li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 14px;
        color: #e2bfff;
        margin-bottom: 15px;
        line-height: 1.6;
    }
    
    .footer-contact li .emoji-icon {
        font-size: 16px;
        display: inline-block;
        margin-top: 2px;
    }
    
    .footer-bottom {
        text-align: center;
        margin-top: 50px;
        padding-top: 25px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 13px;
        color: #d1a3ff;
    }
</style>

<footer class="main-footer">
    <div class="footer-container">
        <div class="footer-col">
            <div class="footer-brand">
                <span>🍔 FoodOrder</span>
            </div>
            <p class="footer-desc">
                Platform andalan pesan-antar makanan online tercepat, praktis, dan menyajikan hidangan berkualitas terbaik dari dapur mitra pilihan kami.
            </p>
            <div class="footer-socials">
                <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-x-twitter"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <div class="footer-title">Tautan Pintas</div>
            <ul class="footer-links">
                <li><a href="home.php">Beranda</a></li>
                <li><a href="menu.php">Menu Favorit</a></li>
                <li><a href="history.php">Riwayat Pesanan</a></li>
                <li><a href="about.php">Tentang Kami</a></li>
                <li><a href="contact.php">Hubungi Kami</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <div class="footer-title">Hubungi Kami</div>
            <ul class="footer-contact">
                <li>
                    <span class="emoji-icon">📍</span>
                    <span>Jl. Kuliner Raya No. 123, Bandung</span>
                </li>
                <li>
                    <span class="emoji-icon">📞</span>
                    <span>+62 812-3456-7890</span>
                </li>
                <li>
                    <span class="emoji-icon">✉️</span>
                    <span>support@foodorder.co.id</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>FoodOrder &copy; <?= date('Y'); ?>. All Rights Reserved.</p>
    </div>
</footer>