<?php

session_start();

require_once("../includes/config.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT username, role FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || $user["role"] != "admin") {
    die("⛔ شما اجازه ورود به پنل مدیریت را ندارید.");
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>پنل مدیریت Kian</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:tahoma;
}

body{
    background:#0f172a;
    color:white;
}

header{
    background:#1e293b;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

header h1{
    font-size:28px;
}

header span{
    font-size:18px;
}

.container{
    width:90%;
    margin:40px auto;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:#1e293b;
    border-radius:15px;
    padding:25px;
    text-align:center;
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
    background:#334155;
}

.card h2{
    margin-bottom:15px;
}

.card p{
    margin-bottom:20px;
}

.card a{
    display:inline-block;
    padding:10px 20px;
    background:#38bdf8;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.card a:hover{
    background:#0ea5e9;
}

.logout{
    margin-top:40px;
    text-align:center;
}

.logout a{
    display:inline-block;
    padding:12px 25px;
    background:#ef4444;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.logout a:hover{
    background:#dc2626;
}

</style>

</head>

<body>

<header>

<h1>پنل مدیریت Kian</h1>

<span>
سلام
<?php echo htmlspecialchars($user["username"]); ?> 👋
</span>

</header>

<div class="container">

<div class="cards">

<div class="card">

<h2>👥 مدیریت کاربران</h2>

<p>مشاهده و مدیریت کاربران سایت</p>

<a href="users.php">ورود</a>

</div>

<div class="card">

<h2>💬 پیام‌های پشتیبانی</h2>

<p>مشاهده پیام‌های کاربران</p>

<a href="support.php">ورود</a>

</div>

<div class="card">

<h2>🎮 مدیریت بازی‌ها</h2>

<p>افزودن و ویرایش بازی‌ها</p>

<a href="games.php">ورود</a>

</div>

<div class="card">

<h2>🎬 مدیریت فیلم و سریال</h2>

<p>افزودن و ویرایش فیلم‌ها</p>

<a href="movies.php">ورود</a>

</div>

<div class="card">

<h2>🛒 مدیریت فروشگاه</h2>

<p>مدیریت محصولات فروشگاه</p>

<a href="shop.php">ورود</a>

</div>

</div>

<div class="logout">

<a href="../logout.php">🚪 خروج از حساب</a>

</div>

</div>

</body>

</html>