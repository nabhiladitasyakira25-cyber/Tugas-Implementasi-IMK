<?php include '../navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>

    <title>Menu Makanan</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f5f5f5;
        }

        .menu-container{

            width:90%;
            margin:40px auto;

        }

        .menu-title{

            font-size:35px;
            color:#6a0dad;
            margin-bottom:30px;
            font-weight:bold;

        }

        .menu-grid{

            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;

        }

        .card{

            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            transition:0.3s;

        }

        .card:hover{

            transform:translateY(-8px);

        }

        .card img{

            width:100%;
            height:200px;
            object-fit:cover;

        }

        .card-body{

            padding:20px;

        }

        .card-body h3{

            margin-bottom:10px;
            font-size:22px;

        }

        .price{

            color:#6a0dad;
            font-size:20px;
            font-weight:bold;
            margin-bottom:15px;

        }

        .btn{

            width:100%;
            display:block;
            text-align:center;
            background:#6a0dad;
            color:white;
            padding:12px;
            border-radius:12px;
            text-decoration:none;
            transition:0.3s;

        }

        .btn:hover{

            background:#5700b3;

        }

    </style>

</head>

<body>

<div class="menu-container">

    <h1 class="menu-title">
        🍔 Daftar Menu Makanan
    </h1>

    <div class="menu-grid">

        <?php

        $foods = [

    ["Ramen Jepang","35000","ramen.jpg"],
    ["Takoyaki","22000","takoyaki.jpg"],
    ["Croffle Ice Cream","28000","croffle.jpg"],
    ["Es Kopi Susu","18000","kopi.jpg"],
    ["Brown Sugar Boba","25000","boba.jpg"],

    ["Ayam Geprek","27000","geprek.jpg"],
    ["Nasi Goreng","24000","nasgor.jpg"],
    ["Kebab Premium","30000","kebab.jpg"],
    ["Spaghetti Carbonara","42000","spaghetti.jpg"],
    ["Hotdog Mozzarella","26000","hotdog.jpg"],

    ["Tteokbokki","32000","tteokbokki.jpg"],
    ["French Fries","17000","fries.jpg"],
    ["Sate Taichan","29000","taichan.jpg"],
    ["Cheese Cake","34000","cake.jpg"],
    ["Mojito Fresh","20000","mojito.jpg"],

    ["Rice Bowl Sambal","28000","ricebowl.jpg"],
    ["Burger Smoke Beef","38000","burger2.jpg"],
    ["Pizza Beef","55000","pizza2.jpg"],
    ["Milkshake Oreo","23000","milkshake.jpg"],
    ["Ice Matcha","21000","matcha2.jpg"]

];

        foreach($foods as $index => $food){

        ?>

        <div class="card">

            <img src="../assets/images/<?= $food[2]; ?>">

            <div class="card-body">

                <h3><?= $food[0]; ?></h3>

                <div class="price">

                    Rp <?= number_format($food[1]); ?>

                </div>

                <a href="detail.php?id=<?= $index + 1; ?>&source=manual" class="btn">
                Lihat Detail
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>
<?php include '../footer.php'; ?>
</body>
</html>