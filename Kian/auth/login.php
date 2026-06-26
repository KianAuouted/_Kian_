<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
<meta charset="UTF-8">
<title>ورود</title>

<style>

body{
    background:#0f172a;
    font-family:tahoma;
}

.box{
    width:400px;
    margin:80px auto;
    background:white;
    padding:25px;
    border-radius:15px;
}

input{
    width:100%;
    padding:12px;
    margin-top:15px;
    font-size:16px;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    background:#2196f3;
    color:white;
    border:none;
    border-radius:8px;
    font-size:18px;
    cursor:pointer;
}

button:hover{
    background:#1976d2;
}

</style>

</head>

<body>

<div class="box">

<h2>ورود به حساب</h2>

<form action="login_check.php" method="POST">

<input
type="email"
name="email"
placeholder="ایمیل"
required>

<input
type="password"
name="password"
placeholder="رمز عبور"
required>

<button type="submit">
ورود
</button>

</form>

</div>

</body>

</html>