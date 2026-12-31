<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../model/userModel.php";
require_once __DIR__ . "/../model/settingsModel.php";

checkAdmin();

$userId = (int) $_SESSION["user"];
$user = getUser($userId);
$action = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "profile") {
        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if (strlen($name) < 2 || strlen($name) > 80) {
            $error = "Name must be 2 to 80 characters";
        } elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Enter a valid email";
        } elseif (userEmailUsed($email, $userId)) {
            $error = "This email is already used";
        } elseif (updateUser($userId, $name, $email)) {
            setcookie("email", $email, time() + 86400 * 30);   // the login page shows the new email
            $_SESSION["msg"] = "Account saved";
            header("Location: settingsController.php");
            exit;
        } else {
            $error = "Could not save";
        }
    } elseif ($action === "password") {
        $current = $_POST["currentPassword"] ?? "";
        $new = $_POST["newPassword"] ?? "";
        $confirm = $_POST["confirmPassword"] ?? "";

        if (!password_verify($current, $user["password"])) {
            $error = "Current password is wrong";
        } elseif (strlen($new) < 6 || strlen($new) > 72) {
            $error = "New password must be 6 to 72 characters";
        } elseif ($new !== $confirm) {
            $error = "The new passwords do not match";
        } elseif (updatePassword($userId, password_hash($new, PASSWORD_DEFAULT))) {
            session_regenerate_id(true);
            $_SESSION["msg"] = "Password changed";
            header("Location: settingsController.php");
            exit;
        } else {
            $error = "Could not save";
        }
    } elseif ($action === "hospital") {
        $hospitalName = trim($_POST["hospitalName"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $email = trim($_POST["hospitalEmail"] ?? "");
        $address = trim($_POST["address"] ?? "");

        if (strlen($hospitalName) < 2 || strlen($hospitalName) > 80) {
            $error = "Hospital name must be 2 to 80 characters";
        } elseif (!preg_match('/^[0-9+() -]{7,20}$/', $phone)) {
            $error = "Enter a valid phone number";
        } elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Enter a valid email";
        } elseif (strlen($address) > 150) {
            $error = "Address is too long";
        } elseif (saveSettings($hospitalName, $phone, $email, $address)) {
            $_SESSION["msg"] = "Hospital details saved";
            header("Location: settingsController.php");
            exit;
        } else {
            $error = "Could not save";
        }
    }
}

// What the form boxes show. After a mistake they keep what was typed.
$hospital = getSettings();

$name = $action === "profile" ? ($_POST["name"] ?? "") : $user["name"];
$email = $action === "profile" ? ($_POST["email"] ?? "") : $user["email"];

$hospitalName = $action === "hospital" ? ($_POST["hospitalName"] ?? "") : ($hospital["hospital_name"] ?? "");
$hospitalPhone = $action === "hospital" ? ($_POST["phone"] ?? "") : ($hospital["phone"] ?? "");
$hospitalEmail = $action === "hospital" ? ($_POST["hospitalEmail"] ?? "") : ($hospital["email"] ?? "");
$hospitalAddress = $action === "hospital" ? ($_POST["address"] ?? "") : ($hospital["address"] ?? "");

require __DIR__ . "/../view/settings.php";
