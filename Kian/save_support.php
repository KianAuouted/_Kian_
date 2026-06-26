<?php

session_start();

require_once("includes/config.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION["user_id"];
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    $stmt = $conn->prepare("INSERT INTO support_messages (user_id, subject, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $subject, $message);

    if ($stmt->execute()) {

        echo "<h2>✅ پیام شما با موفقیت ارسال شد.</h2>";
        echo "<br><a href='index.php'>بازگشت به صفحه اصلی</a>";

    } else {

        echo "❌ خطا در ارسال پیام.";

    }

    $stmt->close();
}

$conn->close();

?>