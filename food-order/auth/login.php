<?php
session_start();

include '../config/koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    if($email == 'admin@foodorder.com' && $password == 'admin123') {
        $_SESSION['user'] = 'Super Admin';
        $_SESSION['role'] = 'admin';
        
        header("Location: ../admin/dashboard.php");
        exit;
    }

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $data = mysqli_fetch_assoc($query);

    if($data){
        if(password_verify($password, $data['password'])){
            $_SESSION['user'] = $data['username'];
            $_SESSION['role'] = 'user';

            if(isset($_POST['remember'])){
                setcookie('user_email', $email, time() + (86400 * 30), "/");
            }

            header("Location: ../pages/home.php");
            exit;
        }else{
            echo "<script>alert('Password salah!')</script>";
        }
    }else{
        echo "<script>alert('Email tidak ditemukan!')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login FoodOrder</title>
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

        .login-box{
            width:340px;
            background:white;
            padding:25px;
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

        .options-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #555;
            cursor: pointer;
            user-select: none;
        }

        .remember-me input {
            accent-color: #6a0dad;
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .forgot-password {
            color: #6a0dad;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }

        .forgot-password:hover {
            color: #5700b3;
            text-decoration: underline;
        }

        .login-btn{
            width:100%;
            padding:12px;
            background:#6a0dad;
            color:white;
            border:none;
            border-radius:12px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .login-btn:hover{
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

        .bottom-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="logo">
        <h1>🍔 FoodOrder</h1>
        <p>Login Portal</p>
    </div>

    <form method="POST">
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

        <div class="options-group">
            <label class="remember-me">
                <input type="checkbox" name="remember">
                Ingat Saya
            </label>
            <a href="forgot-password.php" class="forgot-password">Lupa Password?</a>
        </div>

        <button type="submit" name="login" class="login-btn">
            Login
        </button>
    </form>

    <div class="bottom-text">
        Belum punya akun?
        <a href="register.php">Register</a>
    </div>
</div>

</body>
</html>