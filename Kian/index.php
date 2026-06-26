<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kian</title>

<link rel="stylesheet" href="style.css">

<style>

body{
    margin:0;
    font-family:tahoma;
    background:#0f172a;
    color:white;
}

header{
    background:#1e293b;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 30px;
}

.logo{
    font-size:28px;
    font-weight:bold;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:18px;
    font-size:18px;
}

nav a:hover{
    color:#38bdf8;
}

.hero{
    text-align:center;
    margin-top:100px;
}

.hero h1{
    font-size:42px;
}

.hero p{
    font-size:22px;
    margin-top:20px;
}

.btn{
    display:inline-block;
    margin-top:30px;
    padding:15px 35px;
    background:#38bdf8;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-size:20px;
}

.btn:hover{
    background:#0ea5e9;
}

</style>

</head>

<body>

<header>

<div class="logo">
Kian
</div>

<nav>

<a href="settings.html">⚙️ تنظیمات</a>

<?php
if(isset($_SESSION["user_id"])){
    echo '<a href="dashboard.php">👤 حساب من</a>';
}else{
    echo '<a href="auth/login.php">👤 ورود</a>';
}
?>

<a href="shop.html">🛒 فروشگاه</a>

<a href="games.html">🎮 گیم</a>

<a href="movies.html">🎬 فیلم و سریال</a>

<a href="support.php">💬 پشتیبانی</a>

</nav>

</header>

<section class="hero">

<h1>به سایت Kian خوش آمدید</h1>

<p>
بهترین سایت برای گیم، فیلم، سریال، فروشگاه و پشتیبانی
</p>

<a class="btn" href="games.html">
شروع کنید
</a>

</section>

</body>

</html>