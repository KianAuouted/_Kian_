<?php

session_start();

require_once("../includes/config.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../auth/login.php");
    exit();
}

$result = $conn->query("SELECT id, username, email, role FROM users");

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">

<title>مدیریت کاربران</title>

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
    text-align:center;
    font-size:28px;
}

.container{
    width:95%;
    margin:30px auto;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    color:black;
}

th{
    background:#2196f3;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    border:1px solid #ddd;
    text-align:center;
}

tr:nth-child(even){
    background:#f2f2f2;
}

.delete{
    background:#ef4444;
    color:white;
    padding:8px 15px;
    border-radius:8px;
    text-decoration:none;
}

.delete:hover{
    background:#dc2626;
}

.back{
    display:inline-block;
    margin-top:20px;
    background:#38bdf8;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:8px;
}

</style>

</head>

<body>

<header>

👥 مدیریت کاربران

</header>

<div class="container">

<table>

<tr>

<th>شناسه</th>

<th>نام کاربری</th>

<th>ایمیل</th>

<th>نقش</th>

<th>عملیات</th>

</tr>

<?php

while($row = $result->fetch_assoc()){

echo "

<tr>

<td>".$row['id']."</td>

<td>".$row['username']."</td>

<td>".$row['email']."</td>

<td>".$row['role']."</td>

<td>

<a class='delete'
href='delete_user.php?id=".$row['id']."'
onclick=\"return confirm('آیا از حذف این کاربر مطمئن هستید؟');\">

🗑 حذف

</a>

</td>

</tr>

";

}

?>

</table>

<br>

<a class="back" href="index.php">

⬅ بازگشت به پنل مدیریت

</a>

</div>

</body>

</html>