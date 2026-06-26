<?php

require_once("../includes/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // بررسی خالی نبودن فیلدها
    if (empty($username) || empty($email) || empty($password)) {
        die("لطفاً همه فیلدها را پر کنید.");
    }

    // بررسی تکراری نبودن ایمیل
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("این ایمیل قبلاً ثبت شده است.");
    }

    // رمزنگاری رمز عبور
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // ثبت اطلاعات در دیتابیس
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $passwordHash);

    if ($stmt->execute()) {

        // انتقال به صفحه ورود
        header("Location: login.php");
        exit();

    } else {

        echo "خطا در ثبت نام.";

    }

    $stmt->close();
    $check->close();
}

$conn->close();

?>