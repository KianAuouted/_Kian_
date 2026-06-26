<?php

session_start();

if(!isset($_SESSION["user_id"])){

    header("Location: auth/login.php");
    exit();

}

?>

<!DOCTYPE html>

<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">

<title>پنل کاربری</title>

</head>

<body>

<h1>

سلام

<?php

echo $_SESSION["username"];

?>

👋

</h1>

<p>

خوش آمدی به سایت Kian

</p>

</body>

</html>