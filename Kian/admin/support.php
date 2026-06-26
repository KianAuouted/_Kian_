<?php

session_start();

require_once("../includes/config.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../auth/login.php");
    exit();
}

$sql = "SELECT support_messages.id,
               users.username,
               support_messages.subject,
               support_messages.message,
               support_messages.status,
               support_messages.created_at
        FROM support_messages
        JOIN users ON support_messages.user_id = users.id
        ORDER BY support_messages.created_at DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">

<title>پیام‌های پشتیبانی</title>

<style>

body{
font-family:tahoma;
background:#0f172a;
color:white;
margin:0;
}

h1{
text-align:center;
margin:30px;
}

table{
width:95%;
margin:auto;
border-collapse:collapse;
background:white;
color:black;
}

th{
background:#2196f3;
color:white;
padding:12px;
}

td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

tr:nth-child(even){
background:#f5f5f5;
}

.back{
display:inline-block;
margin:30px;
padding:12px 20px;
background:#38bdf8;
color:white;
text-decoration:none;
border-radius:8px;
}

</style>

</head>

<body>

<h1>💬 پیام‌های پشتیبانی</h1>

<table>

<tr>

<th>شناسه</th>

<th>کاربر</th>

<th>عنوان</th>

<th>پیام</th>

<th>وضعیت</th>

<th>تاریخ</th>

</tr>

<?php

while($row = $result->fetch_assoc()){

echo "

<tr>

<td>{$row['id']}</td>

<td>{$row['username']}</td>

<td>{$row['subject']}</td>

<td>{$row['message']}</td>

<td>{$row['status']}</td>

<td>{$row['created_at']}</td>

</tr>

";

}

?>

</table>

<br>

<a class="back" href="index.php">

⬅ بازگشت به پنل مدیریت

</a>

</body>

</html>