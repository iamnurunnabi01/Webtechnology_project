<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../model/userModel.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $role = $_POST["role"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirmPassword"] ?? "";

    if ($role !== "patient" && $role !== "doctor") {
        $error = "Choose patient or doctor";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email";
    } elseif (strlen($password) < 6 || strlen($password) > 72) {
        $error = "Password must be 6 to 72 characters";
    } elseif ($password !== $confirm) {
        $error = "The passwords do not match";
    } elseif (userEmailUsed($email, 0)) {
        $error = "This email already has an account";
    } else {
        $person = findPerson($role, $email, $phone);

        if (!$person) {
            $error = "No " . $role . " found with this email and phone. Ask the hospital to add you first.";
        } elseif (hasAccount($role, $person["id"])) {
            $error = "An account already exists for this " . $role;
        } elseif (addUser($person["full_name"], $email, password_hash($password, PASSWORD_DEFAULT), $role, $person["id"])) {
            $_SESSION["msg"] = "Account created. Please sign in.";
            header("Location: authController.php");
            exit;
        } else {
            $error = "Could not create the account";
        }
    }
}

require __DIR__ . "/../view/register.php";
