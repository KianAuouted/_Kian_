<?php

session_start();

require_once("../includes/config.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_GET["id"])) {

    $id = intval($_GET["id"]);

    // جلوگیری از حذف مدیر
    if ($id == $_SESSION["user_id"]) {
        die("نمی‌توانید حساب خودتان را حذف کنید.");
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: users.php");
        exit();
    } else {
        echo "خطا در حذف کاربر.";
    }

}

?>