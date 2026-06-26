<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once("../includes/config.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = $_POST["price"];
    $category = $_POST["category"];

    $imageName = "";

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

        $imageName = time() . "_" . basename($_FILES["image"]["name"]);

        move_uploaded_file(
            $_FILES["image"]["tmp_name"],
            "../uploads/products/" . $imageName
        );
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("ssdss", $name, $description, $price, $imageName, $category);

    if ($stmt->execute()) {

        echo "<h2>✅ محصول با موفقیت اضافه شد.</h2>";
        echo "<a href='add_product.php'>افزودن محصول جدید</a>";

    } else {

        echo "❌ خطا در ثبت محصول: " . $stmt->error;

    }

    $stmt->close();
}

$conn->close();

?>