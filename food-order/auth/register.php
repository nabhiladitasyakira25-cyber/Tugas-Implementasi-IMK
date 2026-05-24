<?php

include '../config/koneksi.php';

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email = $_POST['email'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users(username,email,password)
    VALUES('$username','$email','$password')");

    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Register FoodOrder</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#6a0dad,#8e2de2);
        }

        .register-box{

            width:320px;
            background:white;
            padding:22px;
            border-radius:22px;
            box-shadow:0 8px 20px rgba(0,0,0,0.15);

        }

        .logo{
            text-align:center;
            margin-bottom:18px;
        }

        .logo h1{
            color:#6a0dad;
            font-size:28px;
            font-weight:700;
        }

        .logo p{
            color:#777;
            margin-top:5px;
            font-size:14px;
        }

        .input-group{
            margin-bottom:14px;
        }

        .input-group label{
            display:block;
            margin-bottom:6px;
            font-size:14px;
            font-weight:500;
            color:#333;
        }

        .input-group input{

            width:100%;
            padding:11px 14px;
            border-radius:12px;
            border:1px solid #ddd;
            font-size:14px;
            transition:0.3s;

        }

        .input-group input:focus{

            border-color:#6a0dad;
            outline:none;
            box-shadow:0 0 8px rgba(106,13,173,0.2);

        }

        .register-btn{

            width:100%;
            padding:12px;
            background:#6a0dad;
            color:white;
            border:none;
            border-radius:12px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            margin-top:5px;
            transition:0.3s;

        }

        .register-btn:hover{

            background:#5700b3;

        }

        .bottom-text{

            text-align:center;
            margin-top:18px;
            font-size:14px;
            color:#666;

        }

        .bottom-text a{

            color:#6a0dad;
            text-decoration:none;
            font-weight:bold;

        }

    </style>

</head>

<body>

<div class="register-box">

    <div class="logo">

        <h1>🍕 FoodOrder</h1>

        <p>Buat akun baru</p>

    </div>

    <form method="POST">

        <div class="input-group">

            <label>Username</label>

            <input 
                type="text"
                name="username"
                placeholder="Masukkan username"
                required
            >

        </div>

        <div class="input-group">

            <label>Email</label>

            <input 
                type="email"
                name="email"
                placeholder="Masukkan email"
                required
            >

        </div>

        <div class="input-group">

            <label>Password</label>

            <input 
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

        </div>

        <button type="submit" name="register" class="register-btn">
            Register
        </button>

    </form>

    <div class="bottom-text">

        Sudah punya akun?

        <a href="login.php">
            Login
        </a>

    </div>

</div>

</body>
</html>