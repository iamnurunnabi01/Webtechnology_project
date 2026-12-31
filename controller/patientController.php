<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../model/patientModel.php";
require_once __DIR__ . "/../model/doctorModel.php";
require_once __DIR__ . "/../model/appointmentModel.php";

checkAdmin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "delete") {
        deletePatient((int) ($_POST["id"] ?? 0));
        $_SESSION["msg"] = "Patient deleted";
        header("Location: patientController.php");
        exit;
    }

    $editId = (int) ($_POST["editId"] ?? 0);   // 0 means a new record
    $name = trim($_POST["fullName"] ?? "");
    $age = trim($_POST["age"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if (strlen($name) < 2 || strlen($name) > 80) {
        $error = "Name must be 2 to 80 characters";
    } elseif (filter_var($age, FILTER_VALIDATE_INT) === false || $age < 0 || $age > 120) {
        $error = "Age must be 0 to 120";
    } elseif ($gender !== "Male" && $gender !== "Female" && $gender !== "Other") {
        $error = "Choose a gender";
    } elseif (!preg_match('/^[0-9+() -]{7,20}$/', $phone)) {
        $error = "Enter a valid phone number";
    } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email";
    } elseif (strlen($address) > 150) {
        $error = "Address is too long";
    } elseif (patientExists($name, $phone, $editId)) {
        $error = "This patient is already registered";
    } elseif ($editId > 0 ? updatePatient($editId, $name, $age, $gender, $phone, $email, $address) : addPatient($name, $age, $gender, $phone, $email, $address)) {
        $_SESSION["msg"] = $editId > 0 ? "Patient updated" : "Patient added";
        header("Location: patientController.php");
        exit;
    } else {
        $error = "Could not save";
    }
}

$patients = getPatients();
$doctors = getDoctors();
$appointments = getAppointments();

require __DIR__ . "/../view/patients.php";
