<?php

session_start();

require_once("../includes/config.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../auth/login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">

<title>افزودن محصول</title>

<style>

body{
background:#0f172a;
font-family:tahoma;
color:white;
}

.box{
width:600px;
margin:40px auto;
background:#1e293b;
padding:25px;
border-radius:15px;
}

input,textarea,select{

width:100%;
padding:12px;
margin-top:15px;
border-radius:8px;
border:none;

}

button{

width:100%;
padding:14px;
margin-top:20px;
background:#38bdf8;
color:white;
border:none;
border-radius:8px;
font-size:18px;
cursor:pointer;

}

</style>

</head>

<body>

<div class="box">

<h2>➕ افزودن محصول</h2>

<form action="save_product.php" method="POST" enctype="multipart/form-data">

<input
type="text"
name="name"
placeholder="نام محصول"
required>

<textarea
name="description"
placeholder="توضیحات محصول"></textarea>

<input
type="number"
step="0.01"
name="price"
placeholder="قیمت"
required>

<select name="category">

<option>خودرو</option>

<option>لوازم التحریر</option>

<option>قطعات الکترونیک</option>

</select>

<input
type="file"
name="image"
accept="image/*">

<button type="submit">

ذخیره محصول

</button>

</form>

</div>

</body>

</html>