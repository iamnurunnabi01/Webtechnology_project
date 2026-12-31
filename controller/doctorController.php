<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/../model/patientModel.php";
require_once __DIR__ . "/../model/doctorModel.php";
require_once __DIR__ . "/../model/appointmentModel.php";

checkAdmin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "delete") {
        deleteDoctor((int) ($_POST["id"] ?? 0));
        $_SESSION["msg"] = "Doctor deleted";
        header("Location: doctorController.php");
        exit;
    }

    $editId = (int) ($_POST["editId"] ?? 0);   // 0 means a new record
    $name = trim($_POST["fullName"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $status = trim($_POST["status"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $fee = trim($_POST["consultationFee"] ?? "");

    $selected = [];
    foreach (["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"] as $day) {
        if (isset($_POST["day_" . $day])) {
            $selected[] = $day;
        }
    }
    $days = implode(",", $selected);

    if (strlen($name) < 2 || strlen($name) > 80) {
        $error = "Name must be 2 to 80 characters";
    } elseif (!in_array($specialization, ["Cardiology", "Dermatology", "ENT", "General Medicine", "Gynecology", "Neurology", "Orthopedics", "Pediatrics"])) {
        $error = "Choose a specialization";
    } elseif ($status !== "Active" && $status !== "On leave" && $status !== "Inactive") {
        $error = "Choose a status";
    } elseif (!preg_match('/^[0-9+() -]{7,20}$/', $phone)) {
        $error = "Enter a valid phone number";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email";
    } elseif (!is_numeric($fee) || $fee < 0 || $fee > 100000) {
        $error = "Fee must be 0 to 100000";
    } elseif ($days === "") {
        $error = "Choose at least one day";
    } elseif (doctorEmailExists($email, $editId)) {
        $error = "This email is already used";
    } elseif ($editId > 0 ? updateDoctor($editId, $name, $specialization, $phone, $email, $days, $fee, $status) : addDoctor($name, $specialization, $phone, $email, $days, $fee, $status)) {
        $_SESSION["msg"] = $editId > 0 ? "Doctor updated" : "Doctor added";
        header("Location: doctorController.php");
        exit;
    } else {
        $error = "Could not save";
    }
}

$patients = getPatients();
$doctors = getDoctors();
$appointments = getAppointments();

require __DIR__ . "/../view/doctors.php";
