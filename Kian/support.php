<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">
<title>پشتیبانی</title>

<style>

body{
    font-family:tahoma;
    background:#0f172a;
    color:white;
}

.box{
    width:600px;
    margin:50px auto;
    background:#1e293b;
    padding:25px;
    border-radius:15px;
}

input, textarea{
    width:100%;
    padding:12px;
    margin-top:15px;
    border-radius:8px;
    border:none;
    font-size:16px;
}

textarea{
    height:180px;
    resize:none;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    background:#38bdf8;
    color:white;
    border:none;
    border-radius:8px;
    font-size:18px;
    cursor:pointer;
}

button:hover{
    background:#0ea5e9;
}

</style>

</head>

<body>

<div class="box">

<h2>💬 ارسال پیام به پشتیبانی</h2>

<form action="save_support.php" method="POST">

<input
type="text"
name="subject"
placeholder="عنوان پیام"
required>

<textarea
name="message"
placeholder="متن پیام..."
required></textarea>

<button type="submit">

ارسال پیام

</button>

</form>

</div>

</body>

</html>