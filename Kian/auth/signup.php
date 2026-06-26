<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
<meta charset="UTF-8">
<title>ثبت نام</title>

<style>

body{
    font-family:tahoma;
    background:#0f172a;
    color:white;
}

.box{
    width:400px;
    margin:60px auto;
    background:#1e293b;
    padding:25px;
    border-radius:15px;
}

input{
    width:100%;
    padding:12px;
    margin-top:12px;
    border-radius:8px;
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
}

</style>

</head>

<body>

<div class="box">

<h2>ثبت نام</h2>

<form action="register.php" method="POST">

<input type="text" name="username" placeholder="نام کاربری" required>

<input type="email" name="email" placeholder="ایمیل" required>

<input type="password" name="password" placeholder="رمز عبور" required>

<button type="submit">
ثبت نام
</button>

</form>

</div>

</body>

</html>