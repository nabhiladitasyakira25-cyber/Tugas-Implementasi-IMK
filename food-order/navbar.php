<?php

$current_page = basename($_SERVER['PHP_SELF']);

?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

.navbar{

    width:100%;
    background:linear-gradient(135deg,#6a0dad,#8e2de2);
    padding:18px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);

}

.logo{

    color:white;
    font-size:30px;
    font-weight:700;

}

.logo span{

    color:white;

}

.nav-menu{

    display:flex;
    align-items:center;
    gap:20px;

}

.nav-menu a{

    color:white;
    text-decoration:none;
    font-size:16px;
    font-weight:500;
    position:relative;
    transition:0.3s;
    padding:5px 0;

}

.nav-menu a:hover{

    color:#ffd166;

}

.active{

    color:white !important;

}

.active::after{

    content:'';
    position:absolute;
    left:0;
    bottom:-6px;
    width:100%;
    height:3px;
    background:white;
    border-radius:10px;

}

.logout{

    background:#ff4d6d;
    padding:10px 18px !important;
    border-radius:12px;
    transition:0.3s;

}

.logout:hover{

    background:#e63956;
    color:white !important;

}

@media(max-width:768px){

    .navbar{

        flex-direction:column;
        gap:15px;
        padding:20px;

    }

    .nav-menu{

        flex-wrap:wrap;
        justify-content:center;

    }

}

</style>

<div class="navbar">

    <div class="logo">
        🍔 <span>FoodOrder</span>
    </div>

    <div class="nav-menu">

        <a 
            href="home.php"
            class="<?= ($current_page == 'home.php') ? 'active' : ''; ?>"
        >
            Home
        </a>

        <a 
        href="menu.php"
        class="<?= ($current_page == 'menu.php') ? 'active' : ''; ?>"
        >
            Menu
        </a>

        <a 
            href="cart.php"
            class="<?= ($current_page == 'cart.php') ? 'active' : ''; ?>"
        >
            Keranjang
        </a>

        <a 
            href="favorite.php"
            class="<?= ($current_page == 'favorite.php') ? 'active' : ''; ?>"
        >
            Favorite
        </a>

        <a 
            href="promo.php"
            class="<?= ($current_page == 'promo.php') ? 'active' : ''; ?>"
        >
            Promo
        </a>

        <a 
            href="history.php"
            class="<?= ($current_page == 'history.php') ? 'active' : ''; ?>"
        >
            Riwayat
        </a>

        <a 
            href="about.php"
            class="<?= ($current_page == 'about.php') ? 'active' : ''; ?>"
        >
            About
        </a>

        <a 
            href="contact.php"
            class="<?= ($current_page == 'contact.php') ? 'active' : ''; ?>"
        >
            Contact
        </a>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>

</div>