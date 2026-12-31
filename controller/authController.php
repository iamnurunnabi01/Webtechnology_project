<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../model/userModel.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email";
    } elseif ($password === "") {
        $error = "Password is required";
    } else {
        $user = findUser($email);
        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = $user["id"];
            $_SESSION["role"] = $user["role"];
            setcookie("email", $email, time() + 86400 * 30);   // 30 days
            header("Location: " . ($user["role"] === "admin" ? "dashboardController.php" : "myController.php"));
            exit;
        }
        $error = "Wrong email or password";
    }
} else {
    unset($_SESSION["user"]);   // opening the login page logs out
}

require __DIR__ . "/../view/login.php";
