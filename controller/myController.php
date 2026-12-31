<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../model/userModel.php";
require_once __DIR__ . "/../model/appointmentModel.php";

checkLogin();

$user = getUser((int) $_SESSION["user"]);
if (!$user) {   // the account was deleted
    header("Location: authController.php");
    exit;
}
if ($user["role"] === "admin") {
    header("Location: dashboardController.php");
    exit;
}

$appointments = getMyAppointments($user["role"], (int) $user["linked_id"]);

require __DIR__ . "/../view/my-appointments.php";
