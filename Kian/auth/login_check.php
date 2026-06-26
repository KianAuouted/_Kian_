<?php

session_start();

require_once("../includes/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] == "admin") {

                header("Location: ../admin/");
                exit();

            } else {

                header("Location: ../dashboard.php");
                exit();

            }

        } else {

            echo "رمز عبور اشتباه است.";

        }

    } else {

        echo "این ایمیل ثبت نشده است.";

    }

}

$conn->close();

?>